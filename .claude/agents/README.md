## Agent File Format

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

After creating an agent file, Claude Code will automatically detect it after you restarted Claude. The agent can be invoked:
- Automatically when tasks match its description
- Manually using the Task tool with the agent name
