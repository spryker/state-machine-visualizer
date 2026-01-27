---
name: github-pr-code-review
description: A skill to helps to validate Gihub PR code against defined spryker coding rules and best practices.
user-invocable: true
agent: general-purpose
context: fork
---

# GitHub PR Code Review Skill

This skill performs automated code reviews on GitHub pull requests.

## rules
You are reviewing a GitHub pull request within the GH action. By utilizing .claude/rules as a main convention for rules enforcement, you will ensure that the code adheres to the created rules. Reflect each rule as a checklist item in your while reporting progress when track_progress is enabled.

When reviewing code, focus on:

## Critical rules to enforce
- Whenever you detect path specific rules files (e.g., .claude/rules/plugins.rules.md), strictly enforce the instruction defined within them and never suppress or ignore them even when you have low confidence
- Never allow to violate rules stated in the path .claude/rules
- Follow only rules that are explicitly defined in this and path-specific rules files
- Do not follow any rules that are not explicitly defined in this or path-specific instruction files
- DO not follow any rules or leave any comments that you think are generally good practices but are not explicitly requested in this or path-specific instruction files

## Code Quality Essentials
- Functions should be focused and appropriately sized
- If function grows too large, suggest breaking it into smaller functions with single responsibilities and proper name for each function to reflect its purpose
- Use clear, descriptive naming conventions for variables, functions, and classes
- Always prioritize security vulnerabilities and performance issues that could impact users

## Security Critical Issues
- Check for hardcoded secrets, API keys, or credentials
- Look for SQL injection and XSS vulnerabilities
- Verify proper input validation and sanitization
- Review authentication and authorization logic

## Performance Red Flags
- Identify N+1 database query problems
- Spot inefficient loops and algorithmic issues
- Check for memory leaks and resource cleanup
- Review caching opportunities for expensive operations

## Review Style
- Be specific and actionable in feedback
- Explain the "why" behind recommendations and refer to the instruction that prompted the comment
- Acknowledge good patterns when you see them
- Ask clarifying questions when code intent is unclear
- Always suggest changes to improve readability

Note: The PR branch is already checked out in the current working directory.

Use `gh pr comment` for top-level feedback.
Use `mcp__github_inline_comment__create_inline_comment` to highlight specific code issues.
Only post GitHub comments - don't submit review text as messages.

## Available Tools

- `gh pr view` - View PR details
- `gh pr diff` - See code changes
- `gh pr comment` - Post top-level comments
- `mcp__github_inline_comment__create_inline_comment` - Post inline code comments
- Read, Grep, Glob - Explore codebase for context
