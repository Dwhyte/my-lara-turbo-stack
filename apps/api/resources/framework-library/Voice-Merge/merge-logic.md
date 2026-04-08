# Voice Merge Logic

> How Brainer Pro merges a user's voice analysis with default platform frameworks to generate calibration posts. This document defines the priority system, override rules, and generation behavior at each voice data level.

---

## Core Concept

When generating calibration posts, the system combines four data layers:

```
┌─────────────────────────────────┐
│  1. PLATFORM RULES (always on)  │  ← Word count, formatting, algorithm rules
├─────────────────────────────────┤
│  2. VOICE DATA (when available) │  ← User's analyzed tone, vocabulary, patterns
├─────────────────────────────────┤
│  3. FRAMEWORK (fills gaps)      │  ← Structural scaffolding from the library
├─────────────────────────────────┤
│  4. NICHE VOCAB (fills domain)  │  ← Industry-specific language and pain points
└─────────────────────────────────┘
```

**The key rule:** Voice data ALWAYS overrides framework defaults when available. Frameworks only fill what voice data doesn't cover.

---

## Priority Cascade

### Priority 1: Platform Formatting Rules (Always Applied)

These rules are non-negotiable regardless of voice data level:

| Platform | Rules That Always Apply |
|----------|----------------------|
| Threads | 10-120 words, line breaks between thoughts, max 1 emoji, no hashtags |
| LinkedIn | 150-300 words, compelling first 2 lines (above fold), paragraph breaks |
| Twitter/X | 280 chars (single), 3-12 tweets (thread), first tweet stands alone |
| Substack | 500-1500 words, H2 every 200-300 words, short paragraphs, subject line |

**Source files:** `[platform]/[platform]-platform-rules.md`

### Priority 2: Voice Characteristics (Override Framework Defaults)

When voice analysis data exists, these characteristics override the framework's default tone:

| Voice Characteristic | What It Controls | Example Override |
|---------------------|-----------------|-----------------|
| Sentence length | Average words per sentence | Framework default: 12 → Voice data: 8 |
| Capitalization | ALL CAPS usage, title case, lowercase | Framework default: standard → Voice data: lowercase aesthetic |
| Punctuation | Ellipses, em dashes, exclamation marks | Framework default: periods → Voice data: heavy ellipses |
| Vocabulary | Word choices, slang, formality | Framework default: neutral → Voice data: casual + slang |
| Tone register | Formal/casual/edgy spectrum | Framework default: warm casual → Voice data: direct + blunt |
| Opening style | How posts typically start | Framework default: varies → Voice data: always "Listen," |
| Emoji usage | Frequency and type | Framework default: 0-1 → Voice data: never uses emoji |
| Paragraph rhythm | Short bursts vs. flowing paragraphs | Framework default: mixed → Voice data: one-line paragraphs |

**Source:** The user's generated Voice Playbook (output from Brand Voice Agent)

### Priority 3: Framework Structure (Fills Gaps)

When voice data is thin or absent, the framework provides:

- **Hook type** — How the post opens (question, bold statement, story, direct address)
- **Body pattern** — How the middle develops (list, story arc, teach, compare)
- **Close pattern** — How the post ends (CTA, statement, question, nothing)
- **Content flow** — The emotional/logical progression from hook to close
- **Pacing** — Rhythm of the post (builds tension, steady teach, quick hit)

**Source files:** `[platform]/[platform]-frameworks.md`

### Priority 4: Niche Vocabulary (Fills Domain Language)

When the user's content doesn't provide enough industry-specific language:

- **Business terms** — "Students" vs. "clients" vs. "users"
- **Pain point framing** — Which struggles to reference
- **Proof patterns** — What results look like in their niche
- **Tool references** — Platform/tool names their audience recognizes

**Source files:** `Niche-Adaptations/[niche].md`

---

## Override Rules

### Rule 1: Voice Data Always Wins
If the user's analyzed voice says they never use emojis, the framework's emoji suggestion is ignored. If they always use lowercase, the framework's capitalization is overridden.

### Rule 2: Platform Rules Are Non-Negotiable
Even if a user's voice analysis shows they write 500-word Threads posts, the system caps at 120 words for Threads. Platform constraints cannot be overridden.

### Rule 3: Framework Structure Is Invisible at High Voice Levels
At Level 3 (rich voice data), the framework informs structure but the user should never feel like they're reading a "framework." The structure should be invisible scaffolding.

### Rule 4: Niche Vocabulary Is Additive Only
Niche vocab fills gaps — it never replaces vocabulary the user actually uses. If a coach calls their clients "people I work with" instead of "clients," the system uses their language.

### Rule 5: Never Generate Blacklisted Content
Regardless of voice data, framework, or niche — never generate content that violates the AIBlacklist rules (banned sentence structures, corporate jargon, hustle culture language, etc.).

---

## Post Generation Flow

```
INPUT:
  - User's Voice Playbook (may be partial)
  - Confidence level (0-3)
  - Target platform
  - User's niche
  - Content purpose (visibility, authority, conversion, etc.)
  - [Optional] Topic or angle

STEP 1: Load platform rules
  → Apply word count, formatting, and algorithm constraints

STEP 2: Check confidence level
  → Route to appropriate generation path (see confidence-levels.md)

STEP 3: Select framework
  → Based on content purpose + psychological trigger preference
  → If confidence >= 2: framework is background reference
  → If confidence <= 1: framework is primary structure

STEP 4: Load niche adaptation
  → Inject niche vocabulary where voice data doesn't provide domain language

STEP 5: Generate post
  → Merge all layers using priority cascade
  → Voice data fills first, framework fills remaining gaps

STEP 6: Validate
  → Check against platform rules (word count, formatting)
  → Check against AIBlacklist (banned patterns)
  → Check voice consistency (does it sound coherent?)

OUTPUT:
  - Full draft post ready for user review
  - Framework used (for internal tracking)
  - Confidence level (so user knows how much the framework influenced the output)
```

---

## Conflict Resolution

When two data layers disagree:

| Conflict | Resolution |
|----------|-----------|
| Voice says long sentences, platform says short posts | Platform wins — shorten the sentences to fit |
| Framework says "Question hook," voice never asks questions | Voice wins — use a different hook type from the framework |
| Niche vocab says "clients," user says "people I work with" | Voice wins — use user's language |
| Voice data is ambiguous (could be casual or professional) | Framework provides the tiebreaker |
| No voice data AND no niche match | Use framework defaults with neutral conversational tone |

---

## Quality Signals

A well-merged post should:

1. **Sound like one person** — not a patchwork of framework + voice + niche
2. **Feel natural on the platform** — formatting and length match platform norms
3. **Use the user's actual vocabulary** — not generic business-speak
4. **Follow the framework's structure** — without feeling formulaic
5. **Pass the "would they post this?" test** — the user should read it and think "that's close to what I'd write"
