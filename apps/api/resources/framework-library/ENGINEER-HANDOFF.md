# Engineer Handoff: Framework Library for Brainer Pro

**Date:** February 16, 2026
**Author:** Bernadette Shepherd (via AI-assisted build)
**Status:** Content complete — ready for engineering integration

---

## What This Is

A library of **40 proven post frameworks** across 4 platforms, plus a **voice merge system** that Brainer Pro uses to generate calibration posts for users who don't have enough existing content for robust voice analysis.

**The problem it solves:** Brainer Pro scrapes a user's existing content to analyze their voice, then generates full-draft posts. Some users are starting new social accounts with little or no content history. Without voice data, the system needs structural scaffolding to generate posts that still perform well on each platform.

**The solution:** Default post frameworks (proven structural patterns per platform) that merge with whatever voice data IS available, producing usable full-draft posts at any voice data level.

---

## File Inventory (17 files)

```
Products/Brainer Pro (Coming)/Framework-Library/
├── README.md                                    # System overview
├── ENGINEER-HANDOFF.md                          # This file
│
├── Threads/
│   ├── threads-frameworks.md                    # 10 frameworks
│   └── threads-platform-rules.md                # Formatting + algorithm rules
│
├── LinkedIn/
│   ├── linkedin-frameworks.md                   # 10 frameworks
│   └── linkedin-platform-rules.md               # Formatting + algorithm rules
│
├── Twitter-X/
│   ├── twitter-x-frameworks.md                  # 10 frameworks
│   └── twitter-x-platform-rules.md              # Formatting + algorithm rules
│
├── Substack/
│   ├── substack-frameworks.md                   # 10 frameworks (8 newsletter + 2 Notes)
│   └── substack-platform-rules.md               # Formatting + algorithm rules
│
├── Niche-Adaptations/
│   ├── course-creator.md                        # Vocabulary + pain points + proof patterns
│   ├── coach-consultant.md
│   ├── service-provider.md
│   ├── saas-builder.md
│   └── creator-personal-brand.md
│
├── Voice-Merge/
│   ├── merge-logic.md                           # Priority cascade + override rules
│   ├── confidence-levels.md                     # Voice data levels 0-3
│   └── calibration-post-generator.md            # System prompt for generation AI
│
└── Research/
    └── research-log.md                          # Sources + methodology
```

---

## Architecture: How It Works

### The Generation Flow

```
User signs up for Brainer Pro
    │
    ▼
System scrapes their existing content (if any)
    │
    ▼
Brand Voice Agent analyzes voice
    → Outputs: Voice Playbook + confidence_level (0-3)
    │
    ▼
IF confidence_level < 3:
    │
    ├── Load framework library for target platform
    │     → e.g., threads-frameworks.md
    │
    ├── Load platform rules
    │     → e.g., threads-platform-rules.md
    │
    ├── Load niche adaptation for user's niche
    │     → e.g., course-creator.md
    │
    ▼
    Calibration Post Generator merges all layers
    using the priority cascade
    │
    ▼
    Output: 3-7 full-draft calibration posts
    │
    ▼
    User reviews + edits posts
    │
    ▼
    Edits become new voice signal → feeds back into voice model
    │
    ▼
    Next round generates better posts
```

### Priority Cascade (Merge Order)

When generating a post, data layers are applied in this order. Higher priority always wins:

| Priority | Layer | What It Controls | Overrideable? |
|----------|-------|-----------------|---------------|
| 1 (highest) | **Platform Rules** | Word count, formatting, structure constraints | Never |
| 2 | **Voice Data** | Tone, vocabulary, sentence patterns, emoji usage | Only by platform rules |
| 3 | **Framework Structure** | Hook type, body pattern, close pattern, pacing | By voice data when available |
| 4 (lowest) | **Niche Vocabulary** | Industry-specific terms, pain points, proof patterns | By voice data when available |

**Key rule:** Voice data ALWAYS overrides framework defaults when available. Frameworks only fill what voice data doesn't cover.

### Confidence Levels

| Level | Posts Available | Framework Role | Voice Role | Expected User Editing |
|-------|---------------|----------------|-----------|----------------------|
| 0 | 0 posts | Primary (90%) | None — warm conversational default | ~40-50% |
| 1 | 1-5 posts | Primary (70%) | Basic tone overrides | ~25-35% |
| 2 | 6-20 posts | Scaffolding (40%) | Drives vocabulary + tone (50%+) | ~15-20% |
| 3 | 20+ posts | Invisible reference | Drives everything (80%+) | ~5-10% |

**Detection logic:**
```
if posts_count == 0:      confidence = 0
elif posts_count <= 5:    confidence = 1
elif posts_count <= 20:   confidence = 2
else:                     confidence = 3
```

**Edge cases documented in `confidence-levels.md`:**
- Very short posts (under 10 words) → 10 short = 5 normal
- Different language → confidence drops 1 level
- Posts spanning 2+ years → weight recent posts higher
- Reposts/quotes → exclude from count

---

## What Needs to Be Built

### 1. Add `confidence_level` to Brand Voice Agent Output

**Where:** The Brand Voice Agent (system prompt in `System Messages. for Brand Brain Agents (1).md`)

**What:** After voice analysis, the agent should output a `confidence_level` field (integer 0-3) alongside the Voice Playbook. This field determines how heavily the framework library is used.

**Logic:** Based on the number of original posts analyzed (see detection logic above).

### 2. Framework Loading System

**What it does:** Based on the user's target platform, confidence level, and content purpose — selects and loads the right framework(s) into the generation context.

**Inputs:**
- `platform` (string): "threads" | "linkedin" | "twitter-x" | "substack"
- `confidence_level` (int): 0-3
- `content_purpose` (string): "visibility" | "authority" | "conversion" | "engagement" | "relationship" | "proof"

**Behavior:**
- Load the platform's `[platform]-platform-rules.md` (always)
- Load the platform's `[platform]-frameworks.md` and select frameworks matching the content purpose
- At Level 0-1: Load 2-3 full framework definitions (~1500 tokens each)
- At Level 2: Load 1-2 framework definitions
- At Level 3: Summarize framework structures (~500 tokens total)
- Never use the same framework twice in a single calibration set

### 3. Niche Adaptation Loader

**What it does:** Loads niche-specific vocabulary, pain points, and proof patterns based on the user's selected niche.

**Inputs:**
- `niche` (string): "course-creator" | "coach-consultant" | "service-provider" | "saas-builder" | "creator-personal-brand" | "none"

**Behavior:**
- Load the vocabulary and pain point sections from the matching niche file
- Skip the example adaptations (those are documentation, not runtime data)
- Only inject niche vocabulary where the user's own voice data is silent
- If niche = "none", skip this layer entirely

**Token budget:** ~800 tokens per niche file (vocabulary + pain points, skip examples)

### 4. Calibration Post Generator

**What it does:** The core generation engine. Takes all inputs and produces full-draft calibration posts.

**System prompt:** Complete prompt is in `Voice-Merge/calibration-post-generator.md`

**API call structure:**
```
System: [Calibration Post Generator system prompt]
System: [Platform rules for target platform]
System: [Selected framework definitions]
System: [Niche adaptation vocabulary]
User: [Voice Playbook + Brand Brain excerpt + generation request]
```

**Output format (per post):**
```
### Post [N]: [Framework Name]
Platform: [platform]
Purpose: [content purpose]
Framework: [framework name]
Confidence: Level [0-3]

[Full post text]
```

**Plus calibration metadata:**
```
CALIBRATION METADATA
Platform: [platform]
Voice Confidence: Level [0-3]
Posts Analyzed: [count]
Frameworks Used: [list]
Niche Applied: [niche or None]
```

### 5. Calibration Feedback Loop

**What it does:** Analyzes the user's edits to calibration posts and feeds those signals back into the voice model.

**Inputs:**
- Original generated post (text)
- User's edited version (text)
- Diff between the two

**What edits reveal:**
- Words they changed → vocabulary preferences
- Sentences they shortened → length preference
- Hooks they rewrote → opening style preference
- Emojis they removed/added → emoji behavior
- Tone shifts they made → register preference

**Behavior:** Each round of editing effectively increases the confidence level by providing more voice signal.

### 6. Quality Validation (AIBlacklist Check)

**What it does:** Before outputting any post, validates against blacklisted patterns.

**Always reject posts containing:**
- "You're not X, you're Y" sentence format
- "No X. Just Y." sentence format
- Corporate jargon: synergy, utilize, streamline, leverage, optimize
- Hustle culture: crush it, 10x, grind, level up, rise and grind
- Clickbait transitions
- Vague metaphors, generic statements, overpromising
- Emoji overuse (especially as bullet points)

**Full blacklist:** `Brand Brain/AIBlacklist.md`

---

## Token Budget Estimates

| Component | Tokens (approx) |
|-----------|-----------------|
| Calibration Post Generator system prompt | ~1200 |
| Platform rules (per platform) | ~200 |
| Framework definitions (Level 0-1: 2-3 frameworks) | ~3000-4500 |
| Framework definitions (Level 2: 1-2 frameworks) | ~1500-3000 |
| Framework definitions (Level 3: summaries) | ~500 |
| Niche adaptation (vocabulary + pain points) | ~800 |
| Voice Playbook (varies by depth) | ~500-2000 |
| Brand Brain excerpt (relevant sections) | ~1000-2000 |
| **Total per generation call (Level 0-1)** | **~7000-10000** |
| **Total per generation call (Level 3)** | **~4000-6000** |

---

## Integration Points with Existing Systems

### 1. Brand Voice Agent
**File:** `System Messages. for Brand Brain Agents (1).md`
**Change needed:** Add `confidence_level` (int 0-3) to the Voice Playbook output schema. This is the trigger that determines whether frameworks are loaded.

### 2. Hook Engineering System (planned)
**File:** `Strategy & Planning/Hook-Engineering-System-Plan.md`
**Relationship:** Shares the same psychological trigger taxonomy (Curiosity Gap, Social Proof, Contrarian, Identity, Urgency, Relief, Aspiration). When built, each framework's hook type should cross-reference the Hook Pattern Library.

### 3. 5 Thread Types
**File:** `Brand Brain/VoicePlaybook.md`
**Relationship:** Every Threads framework maps to one of the existing types (Call-Out, Proof, Value, Promo, Personality). These are extended, not replaced.

### 4. AI Blacklist
**File:** `Brand Brain/AIBlacklist.md`
**Relationship:** Blacklist rules are embedded in the Calibration Post Generator system prompt. If the blacklist is updated, the generator prompt should be updated to match.

---

## Framework Format Reference

Every framework in the library follows this structure:

```
FRAMEWORK: [Name]
Content Purpose: [Visibility | Authority | Conversion | Engagement | Relationship | Proof]
Psychological Trigger: [Curiosity Gap | Social Proof | Contrarian | Identity | ...]

Structure:
  Hook → Body → Close

Example (Research-Based)
Example (Digital Product Creator Niche)

Voice Merge Notes:
  What stays constant: [structural elements]
  What voice fills: [tone, vocabulary, sentence patterns]
  Low voice data behavior: [what happens at Level 0-1]

Best For / Avoid When / Engagement Pattern
```

**40 frameworks total:**
- Threads: 10 frameworks
- LinkedIn: 10 frameworks
- Twitter/X: 10 frameworks
- Substack: 10 frameworks (8 newsletter + 2 Notes)

---

## Suggested Implementation Order

1. **Add `confidence_level` to Brand Voice Agent** — small change, unblocks everything
2. **Build framework loader** — reads markdown files, selects by platform + purpose
3. **Build niche adaptation loader** — reads vocabulary sections from niche files
4. **Integrate Calibration Post Generator** — the system prompt is ready, wire up the API call
5. **Build quality validation** — AIBlacklist check before output
6. **Build feedback loop** — diff analysis between generated and edited posts
7. **Add calibration metadata** — tracking which frameworks/levels produce the best results

---

## Questions for Engineering

1. **Framework storage:** These are currently markdown files. Should they be converted to structured JSON for programmatic access, or can the system parse the markdown at runtime?
2. **Framework versioning:** When frameworks are updated based on performance data, how should versioning be handled?
3. **User niche detection:** Is niche selected by the user during onboarding, or inferred from their Brand Brain?
4. **Multi-platform:** If a user wants calibration posts for multiple platforms simultaneously, should each platform's generation be a separate API call?
5. **Feedback loop storage:** Where do user edits and the resulting voice signals get stored?

---

## What's NOT Included (Future Work)

- **Live platform data:** Frameworks were built from creator research + training knowledge, not live API scraping. See `Research/research-log.md` for methodology and recommended future research.
- **Performance tracking:** No analytics dashboard for tracking which frameworks produce the lowest edit rates.
- **A/B testing:** No system for testing framework variants against each other.
- **Auto-framework updates:** No mechanism for automatically updating frameworks based on platform algorithm changes.

---

**For the full system documentation, start with the [README.md](README.md) in this directory.**
