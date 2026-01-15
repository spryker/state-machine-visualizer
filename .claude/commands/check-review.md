---
description: Downloads comments made on a Pull Request to validate and fix them if needed.
argument-hint: [pr-number-or-jira-ticket]
---

# Check comments made on a Pull Request

Use the console command `vendor/bin/spryker-ci pr:review:comments {pr-number-or-jira-ticket}` to get comments made on a Pull Reuest. Read through the comments, validate if they make sense and provide feedback to them.

The goal is to either fix them or to provide a response to those comments.

## Validate comments

For each comment check if what was written makes sense and provide feedback if they should be fixed or ask questions the user can add as answer to this comment.

If it makes sense to be fixed, provide the user a short plan summary to be approved before you fix anything.

## Quality assurance

After fixes have been discussed and or applied run the console command `vendor/bin/spryker-ci spryker-ci --latest`. When there are any issues provide the user a short summary of what is wrong and ask if you should fix it.

## Commit

When everything is done, add the changes and commit them. The commit message must be in the form of `{Jira-Ticket} Fixed review comments.` Example: "FRW-12345 Fixed review comments."
