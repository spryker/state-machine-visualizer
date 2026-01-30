## Skill Structure

[Claude Code Skills](https://code.claude.com/docs/en/skills)

```
.claude/skills/
└── my-skill/
    ├── SKILL.md               # Skill definition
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
