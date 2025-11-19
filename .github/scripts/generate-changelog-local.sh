#!/bin/bash
# ============================================================================
# Local Changelog Generation Script
# ============================================================================
#
# This script allows you to test changelog generation locally before running
# it in GitHub Actions.
#
# PREREQUISITES:
# 1. GitHub CLI (gh) - https://cli.github.com/
# 2. GitHub Copilot CLI - npm install -g @github/copilot
# 3. Git repository with remote configured
#
# REQUIRED ENVIRONMENT VARIABLES:
# - GH_TOKEN: GitHub Personal Access Token for PR access via gh CLI
#   Create at: https://github.com/settings/tokens (needs 'repo' scope)
#   Export: export GH_TOKEN=ghp_xxxxxxxxxxxx
#
# - COPILOT_TOKEN: Token for Copilot CLI authentication
#   Use a fine-grained PAT with "Read access to user copilot requests" permission
#   Create at: https://github.com/settings/personal-access-tokens/new
#   Export: export COPILOT_TOKEN=github_pat_xxxxxxxxxxxx
#
# OPTIONAL ENVIRONMENT VARIABLES:
# - MODULE_DIFF_SPLIT_THRESHOLD: Lines threshold for splitting large module diffs (default: 1000)
#   Export: export MODULE_DIFF_SPLIT_THRESHOLD=500
#
# USAGE:
#   ./generate-changelog-local.sh <PR_NUMBER> [context]
#
# EXAMPLES:
#   ./generate-changelog-local.sh 12345
#   ./generate-changelog-local.sh 12345 "Added new customer features"
#
# ============================================================================

set -e

if [ -z "$1" ]; then
  echo "Usage: $0 <PR_NUMBER> [context]"
  echo ""
  echo "Examples:"
  echo "  $0 12345                              # Uses PR title as context"
  echo "  $0 12345 \"Added new customer features\" # Uses custom context"
  echo ""
  echo "Make sure to export required tokens:"
  echo "  export GH_TOKEN=ghp_xxxxxxxxxxxx"
  echo "  export COPILOT_TOKEN=github_pat_xxxxxxxxxxxx"
  exit 1
fi

PR_NUMBER=$1
CONTEXT="$2"

# If no context provided, get it from PR title
if [ -z "$CONTEXT" ]; then
  echo "No context provided, fetching PR title..."
  CONTEXT=$(gh pr view "$PR_NUMBER" --json title -q .title 2>/dev/null || echo "Testing changelog generation")
fi

echo "============================================"
echo "Local Changelog Generation"
echo "============================================"
echo "PR Number: #$PR_NUMBER"
echo "Context: $CONTEXT"
echo ""

# Check prerequisites
if ! command -v gh &> /dev/null; then
  echo "❌ Error: GitHub CLI (gh) not installed"
  echo "   Install from: https://cli.github.com/"
  exit 1
fi

if ! command -v copilot &> /dev/null; then
  echo "❌ Error: GitHub Copilot CLI not installed"
  echo "   Install with: npm install -g @github/copilot"
  exit 1
fi

# Check and set tokens
if [ -z "$GH_TOKEN" ]; then
  # Try to get from gh CLI
  if command -v gh &> /dev/null; then
    GH_TOKEN=$(gh auth token 2>/dev/null)
    if [ -n "$GH_TOKEN" ]; then
      export GH_TOKEN
      echo "✓ Using token from gh CLI"
    else
      echo "⚠️  GH_TOKEN not set, gh CLI will use its authenticated session"
    fi
  fi
fi

if [ -z "$COPILOT_TOKEN" ]; then
  echo "❌ Error: COPILOT_TOKEN not set"
  echo "   COPILOT_TOKEN is required for AI-powered changelog generation"
  echo "   Create a token at: https://github.com/settings/personal-access-tokens/new"
  echo "   Required permission: 'Read access to user copilot requests'"
  echo "   Export: export COPILOT_TOKEN=github_pat_xxxxxxxxxxxx"
  exit 1
fi

echo "✓ Prerequisites check passed"
echo ""

# Clean up previous runs
echo "Cleaning up previous runs..."
rm -rf diffs/ pr.diff changelog-output.md prompt-*.txt temp-outputs/ 2>/dev/null || true

# Run the script (pass tokens as arguments)
bash .github/scripts/generate-changelog.sh "$PR_NUMBER" "$CONTEXT" "$GH_TOKEN" "$COPILOT_TOKEN"

# Show results
echo ""
echo "==================================="
echo "Results:"
echo "==================================="
cat changelog-output.md
