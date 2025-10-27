When reviewing code, focus on:

## Critical instructions to enforce
- Whenever you detect path specific instructions files (e.g., .github/instructions/plugins.instructions.md), strictly enforce the instruction defined within them and never suppress or ignore them even when you have low confidence
- Never allow to violate instructions stated in the path instructions files
- Follow only instructions that are explicitly defined in this and path-specific instruction files
- Do not follow any instructions that are not explicitly defined in this or path-specific instruction files
- DO not follow any instructions or leave any comments that you think are generally good practices but are not explicitly requested in this or path-specific instruction files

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
