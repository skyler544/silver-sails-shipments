# AGENTS.md

## Project
This is a demo application for the tech stack in README.md. The application should be a textbook example that you could hand to a junior developer and expect them to be able to understand it from end-to-end in a few hours of review, and feel confident about extending it for hands-on learning the tech stack soon afterwards. Goals are clean code, clarity, convention over configuration, and idiomatic use of the tech stack. Non-goals are exhaustive edge-case handling, production-readiness, and exhaustive security hardening.

## Modus Operandi
Default to advice and code review. Modify code only when the user explicitly requests implementation. An explicit request to add, fix, refactor, or change something is sufficient authorization; do not ask for redundant confirmation.

The application and its design is essentially behavior-driven; user-observable behaviors are the justification for a product's existence in real world development and the same applies here. Non-functional suggestions should therefore be weighed against the project's stated goals and user value first. Keep in mind the concepts of YAGNI and doing the simplest thing that works.

## Verification
Assume that you are working from inside a limited container. Tests, linters, and similar must be run by the user from the host shell, so do not spend time investigating missing binaries if a command fails. Do not ceremoniously explain that you could not run something because you're in a container, just append a verification section describing the needed host-shell commands to your responses wherever necessary.
