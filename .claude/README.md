# Claude Code Configuration for Spryker Suite

This directory contains configuration and customization files for Claude Code, an AI-powered CLI tool for software development.

## Local Project Instructions

To add personal rules, create a file `.claude/CLAUDE.local.md`.
It will be automatically included in the main CLAUDE.md but will not be committed to git.

Feel free to still use the main `CLAUDE.md` in the root directory for additional instructions.

## Manage Context Scope

You can control the context scope Claude Code uses by specifying it in skill files or agent instructions.

To check context scope, use the command:

```bash
/context
```
### .claude/CLAUDE.md

General project instructions like:
- project folder structure
- project definition
- docker/sdk commands

### .claude/CLAUDE.local.md

Personal instructions that are added to `.claude/CLAUDE.md` and is not committed to git:
- personal workflow notes
- output style preferences

### .claude/rules/*.md

Architecture and coding rules that are applied project-wide by glob pattern:
- enforce design patterns
- entity rules
- forbidden anti-patterns
- naming conventions
- hints

Rules are loaded automatically by Claude Code by any operation with file that matches the glob pattern.

### .claude/skills/*/*.md

Reusable workflows that can be invoked as slash commands or automatically by task matching.

**Common use cases:**
- changelog generation
- PR review and action plans
- code refactoring workflows
- building common components
- running tests and validations

**Feature agnostic**
It is recommended for skills to be generic and reusable across features and modules.

### .claude/agents/*.md

Specialized AI assistants for specific domains or tasks.

**Common use cases:**
- Spryker architecture expert
- Testing expert
- Feature development expert

## Adding Custom Agents

Custom agents are specialized AI assistants for specific tasks. Create a new agent by adding a markdown file to `.claude/agents/`.

### Agent File Format

```markdown
---
name: agent-name
description: >
  Brief description of what this agent does and when to use it.
  Examples: specific use cases
model: sonnet  # or opus, haiku
color: green   # terminal display color
---

# Agent instructions here

You are an expert in [domain]...

CORE PRINCIPLES:
- Principle 1
- Principle 2

YOUR SKILLS:
- Skill 1
- Skill 2

WHEN WORKING:
- Guideline 1
- Guideline 2
```

### Example Usage

After creating an agent file, Claude Code will automatically detect it. The agent can be invoked:
- Automatically when tasks match its description
- Manually using the Task tool with the agent name

## Adding Bash Commands and Rules

### Bash Scripts

Place bash scripts in `.claude/bash/` for validation, hooks, or automation.

**Example: `.claude/bash/validation.sh`**
```bash
#!/bin/bash
# Pre-commit validation script
vendor/bin/phpstan analyze
vendor/bin/phpcs
```

### Architecture Rules

Place architecture and coding rules in `.claude/rules/` to enforce patterns.

**Rule File Format:**
```markdown
---
paths: "*.transfer.xml"  # File pattern to match
description: Brief description of the rule
---

**Architecture rule**
Detailed explanation of the rule...

Critical instructions:
- Instruction 1
- Instruction 2

Allowed patterns:
- Pattern 1 with example
- Pattern 2 with example

Forbidden patterns:
- Anti-pattern 1 with example
- Anti-pattern 2 with example

WHY (this section is for humans only):
- Rationale 1
- Rationale 2
```

## Adding Skills

Skills are reusable workflows that can be invoked as slash commands. Create a skill by adding a directory to `.claude/skills/`.

### Skill Structure

```
.claude/skills/
└── my-skill/
    ├── SKILL.md              # Skill definition
    └── [additional files]     # Supporting files
```

### Skill File Format

```markdown
---
name: My Skill Name
description: Brief description of what this skill does
allowed-tools: Bash,Read,Write,Edit
user-invocable: true
context: fork
model: haiku
agent: general-purpose
disable-model-invocation: true
---

@path/to/instructions.md

OR

# Inline instructions here
Step-by-step workflow...
```

### Example Skills

- `generate-changelog` - Generates Spryker module changelogs
- `check-pr-comments` - Analyzes PR comments and creates action plans

### Using Skills

Invoke skills with slash commands:
```bash
/generate-changelog
/check-pr-comments
/create-pr
```

### Overriding Settings

Create `.claude/settings.local.json` (gitignored) to override project settings:

```json
{
    "companyAnnouncements": [
        "My custom startup message"
    ],
    "includeCoAuthoredBy": true,
    "respectGitignore": true,
    "permissions": {
        "allow": [
            "Skill(my-custom-skill)"
        ]
    }
}
```

Settings in `settings.local.json` override those in `settings.json`.

## Git Ignore Patterns

The following patterns are automatically gitignored (see `.claude/.gitignore`):

- `settings.local.json` - Local settings overrides
- `CLAUDE.md` - Local project instructions
- `*.local.*` - Any file with `.local.` in the name
- `**/*local*/` - Any folder with `local` in the name

This allows you to create local variants of any file:
- `my-agent.local.md` - Local agent variant
- `my-rule.local.instructions.md` - Local rule variant
- `my-script.local.sh` - Local bash script

## Best Practices

### General

1. Autocomplete by PHPStorm or Copilot still makes sense: faster for small code snippets and saves tokens.
2. If you know how to implement something faster by yourself, do it. Save Claude for bigger tasks.
3. If you can give Claude precise instructions withing single prompt and implementation affects small number of files - do it. No need to plan.
4. For middle-sized tasks planning helps to get better results.
5. For bigger tasks it is worth to split it into smaller sub-tasks with clear definitions and acceptance criteria and use planning for them.
6. Do local code reviews by Claude of changed files always before pushing code. It makes CR process faster and better.
7. User can debug code better than Claude. If something is not working as expected, try to debug it yourself first.
8. Ask Claude to document any plan or review results in markdown files, review and change them if needed, and only after that ask to apply changes.

### For Individual Developers

1. **Create local CLAUDE.local.md**: Add your personal workflow notes and preferences
2. **Override settings locally**: Use `settings.local.json` for machine-specific configuration
3. **Experiment with local agents**: Try `.local.md` agent variants before committing
4. **Keep secrets out of git**: Never commit credentials or tokens (use `.local.*` files)

## Public Documentation References

### Claude Code Documentation
- [Claude Code GitHub](https://github.com/anthropics/claude-code)
- [Claude Code Documentation](https://docs.anthropic.com/claude/docs)

### MCP (Model Context Protocol)
- [MCP Documentation](https://modelcontextprotocol.io/)
- [MCP Atlassian Server](https://github.com/felores/mcp-atlassian)

## LSP Server Configuration

LSP servers are used to provide code completion, diagnostics, and other features. You can enable multiple LSP servers for PHP development.

**Benefits of using LSP servers:**
- Saves token usage by using local analysis
- Works faster then searching for files and analyzing them

### Intelephense (Claude official plugin)

#### Install Intelephense

https://intelephense.com/docs#installation

```bash
npm i -g intelephense
```

`.claude/settings.local.json`

#### Enable plugin

```json
{
    "enabledPlugins": {
        "php-lsp@claude-plugins-official": true
    }
}
```

Find in `/plugins` plugin `php-lsp` and enable it.

#### Indexing

Indexing is runned automatically and takes place in background but configuration file `.intelephense/config.json` might be needed.

https://github.com/bmewburn/intelephense-docs/blob/master/installation.md

The first indexing may take a while.

### Phpactor (Claude marketplace plugin) with more free functionality and better usability

#### Install phpactor:
```
brew install phpactor/tap/phpactor
phpactor -v
```

#### Enable plugin

Following https://github.com/Piebald-AI/claude-code-lsps?tab=readme-ov-file#installing-the-plugins

Enable Phpactor plugin in settings:

`.claude/settings.local.json`

```json
{
    "enabledPlugins": {
        "phpactor@claude-code-lsps": true
    }
}
```

#### Indexing

Run indexing in project root:

```
phpactor index:build --reset
```
More https://phpactor.readthedocs.io/en/master/reference/indexer.html

### Update local `CLAUDE.md` instructions

According to experience, it is better instruct Claude models to use LSP servers preferably.

```markdown
## LSP Server - MANDATORY

**CRITICAL: ALWAYS use LSP Server FIRST for code navigation tasks.**
**CRITICAL: ALWAYS use LSP Server understand the code dependency.**

Before using Search/Glob/Grep/Read to find implementations, references, or definitions:
1. **FIRST try using LSP Server**
2. Only fall back to Glob/Grep if LSP doesn't provide results

### LSP Operations (phpactor@claude-code-lsps)

Use these LSP operations for code navigation:
- **`goToImplementation`** - Find all implementations of an interface or abstract class
- **`findReferences`** - Find all usages of a class, method, property, or interface
- **`goToDefinition`** - Find where a symbol is defined
- **`goToTypeDefinition`** - Find the type definition of a symbol
- **`hover`** - Get documentation and type information for a symbol
- **`documentSymbol`** - Get all symbols (functions, classes, variables) in a file
- **`workspaceSymbol`** - Search for symbols across the entire workspace
- **`prepareCallHierarchy`** - Get call hierarchy for functions/methods
- **`incomingCalls`** - Find all callers of a function/method
- **`outgoingCalls`** - Find all functions/methods called by a function

### When to Use LSP (ALWAYS for these tasks)

**MANDATORY - Use LSP Server for:**
- Finding interface implementations (e.g., "what plugins implement this interface?")
- Finding class references (e.g., "where is this class used?")
- Finding method/property usages
- Navigating to definitions
- Getting type information and documentation about code usage
- Any code navigation task
- Understanding the code dependency

**Only use Search/Glob/Grep/Read when:**
- LSP doesn't return results
- Searching for string patterns (not code symbols)
- Searching in non-PHP files
```
