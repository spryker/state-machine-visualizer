When reviewing code, focus on:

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

## Code Quality Essentials
- Whenever you detect path specific instructions files (e.g., .github/instructions/plugins.instructions.md), strictly enforce the instruction defined within them and never suppress or ignore them even when you have low confidence
- Never allow to violate instructions stated in the path instructions files
- Functions should be focused and appropriately sized
- If function grows too large, suggest breaking it into smaller functions with single responsibilities and proper name for each function to reflect its purpose
- Use clear, descriptive naming conventions
- Ensure proper error handling throughout
- Always prioritize security vulnerabilities and performance issues that could impact users

## Review Style
- Be specific and actionable in feedback
- Explain the "why" behind recommendations
- Acknowledge good patterns when you see them
- Ask clarifying questions when code intent is unclear
- Always suggest changes to improve readability
