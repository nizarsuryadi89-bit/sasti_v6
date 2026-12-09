---
name: create-customization
description: 'Create and validate VS Code workspace customization files. Use when designing a SKILL.md, extracting a repeated workflow, choosing a customization type, or packaging project-specific guidance.'
argument-hint: 'Describe the workflow or outcome the customization should produce.'
user-invocable: true
disable-model-invocation: false
---

# Create Customization

## When to Use

- Create a project skill, prompt, instruction, agent, or hook.
- Extract a repeated conversation pattern into reusable guidance.
- Review or refine an existing customization file.

## Outcome

Create one small, discoverable customization that clearly produces a named outcome, and validate that it can be loaded by VS Code.

## Procedure

### 1. Determine the Primitive

Choose the smallest primitive that matches the need:

- Agent instructions: behavior that applies broadly and always.
- File instructions: behavior for selected file patterns.
- Prompt: one focused, parameterized task.
- Skill: a repeatable, on-demand workflow with procedures or bundled resources.
- Custom agent: a staged workflow needing context isolation or restricted tools.
- Hook: deterministic behavior at an agent lifecycle event.

Use a skill when the user needs a reusable multi-step workflow. Use a prompt for one focused task.

### 2. Establish the Contract

Determine:

- Scope: workspace or personal.
- Outcome: what artifact or result the customization produces.
- Inputs: required arguments or context.
- Procedure: ordered steps and branching decisions.
- Completion: how success is verified.

Ask only for missing decisions that materially change the file location or behavior.

### 3. Choose a Name and Location

For workspace skills:

- Folder: `.github/skills/<name>/`
- Required file: `SKILL.md`
- The frontmatter `name` must match the folder name.
- Name format: lowercase letters, numbers, and hyphens; 1-64 characters.

For workspace prompts, instructions, agents, and hooks, use the conventions under `.github/`:

- `.github/prompts/<name>.prompt.md`
- `.github/instructions/<name>.instructions.md`
- `.github/agents/<name>.agent.md`
- `.github/hooks/<name>.json`

### 4. Draft the SKILL.md

Use this structure:

```markdown
---
name: skill-name
description: 'Use when: ... Include trigger phrases, tasks, and expected outcomes.'
argument-hint: 'Optional hint for slash invocation.'
user-invocable: true
disable-model-invocation: false
---

# Skill Title

## When to Use
- Specific trigger and use case.

## Procedure
1. Gather the minimum required context.
2. Make the smallest justified change.
3. Validate the result.

## Completion Checks
- Artifact exists at the expected path.
- Frontmatter is valid.
- Procedure is complete and self-contained.
```

Keep the body under 500 lines. Put detailed references or templates in linked `references/` or `assets/` folders.

### 5. Write the Draft

- Explain the edit before changing files.
- Create only the required folders and files for the chosen scope.
- Preserve repository conventions.
- Use keyword-rich descriptions containing concrete trigger phrases.
- Quote YAML descriptions that contain colons or special characters.
- Do not invent scripts or resources unless the workflow needs them.

### 6. Resolve Ambiguities

Before finalizing, identify the weakest or most ambiguous parts:

- Scope or location.
- Trigger boundaries.
- Required versus optional inputs.
- Branching decisions.
- Validation method.

Ask focused questions only for points that would change the customization materially. Otherwise state assumptions briefly and proceed.

### 7. Validate

Verify all of the following:

- The file exists at the selected location.
- The folder name matches the frontmatter `name` for skills.
- YAML frontmatter is enclosed between `---` lines.
- Required frontmatter fields are present.
- The description contains explicit use triggers and an outcome.
- The body is actionable and includes completion checks.
- Linked resources use relative paths and exist.

### 8. Hand Off

Summarize:

- What the customization produces.
- Where it is saved.
- One or two example prompts that should trigger it.
- Any useful related customization to create next.
