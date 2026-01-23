## Rules format

[Claude Code memory](https://code.claude.com/docs/en/memory#basic-structure)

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
