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
  echo "Example: $0 12345 \"Added new customer features\""
  echo ""
  echo "Make sure to export required tokens:"
  echo "  export GH_TOKEN=ghp_xxxxxxxxxxxx"
  echo "  export COPILOT_TOKEN=github_pat_xxxxxxxxxxxx"
  exit 1
fi

PR_NUMBER=$1
CONTEXT="${2:-Testing changelog generation}"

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

# Check required environment variables
if [ -z "$GH_TOKEN" ]; then
  echo "❌ Error: GH_TOKEN environment variable not set"
  echo "   Export with: export GH_TOKEN=ghp_your_token_here"
  exit 1
fi

if [ -z "$COPILOT_TOKEN" ]; then
  echo "⚠️  Warning: COPILOT_TOKEN not set, using GH_TOKEN"
  export COPILOT_TOKEN=$GH_TOKEN
fi

echo "✓ Prerequisites check passed"
echo ""

# Clean up previous runs
echo "Cleaning up previous runs..."
rm -rf diffs/ pr.diff changelog-output.md prompt-*.txt temp-outputs/ 2>/dev/null || true

# Run the script
bash .github/scripts/generate-changelog.sh "$PR_NUMBER" "$CONTEXT"

# Show results
echo ""
echo "==================================="
echo "Results:"
echo "==================================="
cat changelog-output.md
