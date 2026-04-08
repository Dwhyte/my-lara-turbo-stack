# Onboarding Flow — LLM Prompts Reference

This document lists all prompts used during the **Build Voice Profile** onboarding flow, from website scraping through calibration post generation. Use it to understand what each prompt does, when it runs, and where to edit it.

---

## Flow Overview

```
Step 0: Scraping website (or manual brand input)
   → inferBrandVoice, inferNiche
Step 1: Importing examples (fetch social posts) — no LLM
Step 2: Transcribing — no LLM
Step 3–4: Voice analysis
   → VoiceAnalysisService.analyze()
Step 5: Building voice profile — no LLM (uses analysis output)
Step 6: Generating calibration posts
   → PostGenerationService (system + user prompts)
Step 7: Preparing drills — no LLM
```

---

## Step 0: Website Scraping / Manual Brand Input

**When:** User provides a website URL or manual brand info (mission, about, values, target audience).

**Events:** `VoiceProfileProgress(0, 'scraping_website', 'Analyzing your website content')`

### 1. Brand Voice Inference

**Purpose:** Extract brand voice and visual identity from scraped website content (or manual input).

**Location:** `apps/api/app/Services/WebsiteScrapingService.php` → `inferBrandVoice()`

**Model:** Claude Sonnet 4 (Anthropic)

**System instruction:**
```
You are a brand strategist expert at analyzing websites to extract brand voice and visual identity.
```

**User prompt:**
```
You are a brand strategist analyzing a website to extract brand voice and visual identity.

BRAND CONTEXT:
- Brand Colors: {colors}
- Brand Fonts: {fonts}
- About/Tagline: {about}

WEBSITE TEXT CONTENT:
{textContent}

Analyze this brand and return a JSON object with these exact fields:

{
  "visual_identity_description": "A detailed 3-4 sentence paragraph describing the brand's visual language, including color psychology, typography personality, imagery style, and overall mood. Write in third person professional tone.",
  "purpose": "A single sentence describing what the brand aims to achieve for its customers.",
  "audience": "A single sentence describing who the brand is speaking to (demographics and psychographics).",
  "tone": ["tag1", "tag2", "tag3"],
  // 3-4 adjective phrases describing HOW the brand communicates
  // Examples: "Direct and straightforward", "Warm and conversational", "Professional yet approachable"
  "emotions": ["emotion1", "emotion2", "emotion3"],
  // 3-4 phrases describing the emotions the brand evokes or addresses
  "character": ["trait1", "trait2", "trait3"],
  // 3-4 phrases describing the brand's personality as if it were a person
  "syntax": ["pattern1", "pattern2", "pattern3"],
  // 3-4 phrases describing the brand's writing patterns
  "language": ["style1", "style2", "style3"]
  // 3-4 phrases describing vocabulary and language choices
}

IMPORTANT:
- Be specific to THIS brand, not generic
- Infer from the actual content, don't make assumptions
- Each array should have 3-4 items
- Return ONLY valid JSON, no markdown or explanation
```

**Note:** Manual brand input (mission, about, values, target audience) uses the same `inferBrandVoice` prompt — the text is built from those fields.

---

### 2. Niche Inference

**Purpose:** Classify the business into a niche for calibration post generation (course-creator, coach-consultant, etc.).

**Location:** `apps/api/app/Services/WebsiteScrapingService.php` → `inferNiche()`

**Model:** Claude Sonnet 4 (Anthropic)

**System instruction:**
```
You classify businesses into niches. Return only valid JSON.
```

**User prompt:**
```
You are classifying a business website into one of these niches for content generation:

- **course-creator**: Online course creators, template/digital product sellers, membership sites, workshop facilitators. Keywords: courses, modules, Kajabi, Teachable, enrollment, launch, students, curriculum.
- **coach-consultant**: Business/life coaches, strategy consultants, fractional executives, advisors. Keywords: coaching, 1:1, sessions, retainers, clients, packages, discovery calls.
- **service-provider**: Freelancers, agencies, done-for-you services. Keywords: services, projects, deliverables, clients, retainers, scope.
- **saas-builder**: Software/platform companies, subscription products. Keywords: SaaS, platform, subscription, API, software, product.
- **creator-personal-brand**: Content creators, influencers, personal brands. Keywords: creator, audience, content, community, personal brand.
- **none**: Cannot determine or doesn't fit the above.

WEBSITE CONTENT:
About: {about}
Purpose: {purpose}
Audience: {audience}

TEXT:
{textContent}

Return ONLY a JSON object: {"niche": "course-creator"} or {"niche": "coach-consultant"} or {"niche": "service-provider"} or {"niche": "saas-builder"} or {"niche": "creator-personal-brand"} or {"niche": "none"}
No explanation. Valid niche values only.
```

---

## Steps 3–4: Voice Analysis

**When:** After social posts are fetched and website data (if any) is available.

**Events:** `VoiceProfileProgress(3, 'identifying_themes')`, `VoiceProfileProgress(4, 'tone_pacing_signals')`

### 3. Voice Analysis (Social Posts + Website)

**Purpose:** Extract voice patterns, brand characteristics, and content structure. **Voice/tone comes from social posts first; website is for brand context.**

**Location:** `apps/api/app/Services/VoiceAnalysisService.php` → `analyze()` → `buildAnalysisPrompt()`

**Model:** Claude Sonnet 4 (Anthropic)

**System instruction:**
```
You are an expert at analyzing brand voice and extracting voice patterns from content.
```

**User prompt structure:**
- Data context (post count, platforms, website yes/no, avg length)
- **Data source priority** (varies by scenario — see below)
- Social media posts (with platform labels)
- Website content (mission, about, values) — when present
- JSON schema for extraction (tone, vocabulary, brand_voice, content_beliefs, etc.)
- Provenance rules
- Extraction guidelines

**Data source priority (injected dynamically):**

| Scenario | Instructions |
|----------|--------------|
| **Posts + Website** | VOICE & TONE from posts only. BRAND CONTEXT from website primarily, posts to fill gaps. |
| **Posts only** | VOICE from posts. BRAND CONTEXT inferred from posts. |
| **Website only** | FALLBACK: Use website for both. Set voice_provenance to "website". |
| **Neither** | Extract what you can. Set voice_provenance to "fallback". |

**Edit:** `VoiceAnalysisService::buildAnalysisPrompt()` and `buildSourcePriorityInstructions()`

---

## Step 6: Calibration Post Generation

**When:** After Brand Brain is populated from voice analysis.

**Events:** `VoiceProfileProgress(6, 'generating_calibration_posts')`

### 4. Calibration Post Generator (System Prompt)

**Purpose:** Orchestrate how the LLM merges voice data, frameworks, niche, and platform rules when generating posts.

**Location:** `apps/api/resources/framework-library/Voice-Merge/calibration-post-generator.md`

**Loaded by:** `FrameworkLibraryService::getCalibrationPostGeneratorPrompt()`

**Content:** See the file directly. Key sections:
- Inputs (Voice Playbook, Confidence Level, Platform, Niche, Content Purpose, Brand Brain)
- Behavior by confidence level (0–3)
- Platform rules (Threads, LinkedIn, Twitter/X, Substack)
- Framework selection logic
- Quality checks (blacklist, voice consistency)
- Output format

**Edit:** `apps/api/resources/framework-library/Voice-Merge/calibration-post-generator.md`

---

### 5. Platform Rules (System Prompt)

**Purpose:** Platform-specific formatting rules (word count, line breaks, emoji, hashtags).

**Location:** `apps/api/resources/framework-library/{Platform}/{platform}-platform-rules.md`

- Threads: `Threads/threads-platform-rules.md`
- LinkedIn: `LinkedIn/linkedin-platform-rules.md`
- Twitter/X: `Twitter-X/twitter-x-platform-rules.md`
- Substack: `Substack/substack-platform-rules.md`

**Loaded by:** `FrameworkLibraryService::getPlatformRules($platform)`

**Edit:** The corresponding `*-platform-rules.md` file for the platform.

---

### 6. Framework Definitions (System Prompt, when confidence < 3)

**Purpose:** Structural patterns (hook, body, close) for posts when the user has limited voice data.

**Location:** `apps/api/resources/framework-library/{Platform}/{platform}-frameworks.md`

**Loaded by:** `FrameworkLibraryService::getFrameworks()`

**Edit:** The corresponding `*-frameworks.md` file.

---

### 7. Niche Adaptation (System Prompt, when confidence < 3 and niche set)

**Purpose:** Niche-specific vocabulary and pain points (course-creator, coach-consultant, etc.).

**Location:** `apps/api/resources/framework-library/Niche-Adaptations/{niche}.md`

**Loaded by:** `FrameworkLibraryService::getNicheAdaptation()`

**Edit:** `Niche-Adaptations/course-creator.md`, `coach-consultant.md`, etc.

---

### 8. Calibration Post User Prompt

**Purpose:** The actual generation request — topic, constraints, confidence guidance, calibration feedback.

**Location:** `apps/api/app/Services/PostGenerationService.php` → `buildPostPrompt()`

**Model:** User's LLM preference (OpenAI or Anthropic)

**Structure:**
```
{Brand Brain context}
{Calibration feedback from past edits — if any}

=== CALIBRATION CONTEXT ===
{Voice confidence guidance by level 0–3}
{Niche section if set}
{Content purpose if set}

Generate a {platform} post about: {topic}.
{AVOID patterns if retrying after blacklist}

Platform constraints for {platform}:
- Maximum length: {maxChars} characters. Your post MUST be under {maxChars} characters. This is a hard limit.
- TARGET LENGTH: SHORT (aim for {shortTarget} characters). Make it punchy, skimmable, double-tap worthy. One clear idea. Minimal setup.
- Style: {platform-specific style}

Requirements:
- IMPORTANT: This is a BRAND post, not a personal diary entry. The post must relate to the brand's domain, expertise, or audience.
- Write in the brand's authentic voice and tone
- Match the brand's communication style and formatting preferences
- Use signature phrases and language patterns from the Brand Brain when available
- Reference Brand DNA (mission, purpose, target audience, problem you solve) to ground the post in the brand's identity
- Make it engaging and appropriate for {platform}
- The reader should understand what this brand is about from reading the post

CRITICAL: Output ONLY the raw post text. No preamble (e.g. "Sure! Here's a post for..."), no --- separators, no markdown headers, no explanations. Start directly with the first word of the post.
```

**Confidence guidance (injected by level):**
- **Level 0:** Use Brand Brain as PRIMARY source. Default warm, conversational, direct.
- **Level 1:** Start with voice signals, lean on Brand Brain for topic/messaging.
- **Level 2:** Voice drives vocabulary/tone, Brand Brain for alignment.
- **Level 3:** Voice drives everything. Brand Brain for alignment check.

**Edit:** `PostGenerationService::buildPostPrompt()`

---

### 9. Shorten Prompt (Fallback)

**Purpose:** When the generated post exceeds the character limit, a second LLM call shortens it.

**Location:** `apps/api/app/Services/PostGenerationService.php` → `generateSinglePost()`

**Prompt:**
```
The following post is too long. Shorten it to under {maxChars} characters while keeping the core message and voice. Return only the shortened post.

{post content}
```

**Model:** Same as calibration. Temperature 0.3. No system prompt.

---

## API Call Structure for Calibration Posts

```
System: [Calibration Post Generator — calibration-post-generator.md]
System: [Platform rules for target platform — threads-platform-rules.md etc.]
System: [Framework definitions — when confidence < 3]
System: [Niche adaptation — when niche set and confidence < 3]
User: [Examples of your writing (actual social posts) + Brand Brain + Calibration context + buildPostPrompt output]
```

**Examples of your writing:** The user's actual social posts from `social_posts` are injected at the top of the context. This block is built by `ContextBuilderService::buildWritingExamplesBlock()` and instructs the LLM to use these as the primary reference for voice and style.

---

## Topic Ideas (No LLM)

Topics for calibration posts are built by `CalibrationTopicService` from:
- Brand DNA signals (mission, problem, audience, differentiators)
- Social post themes and beliefs
- Website content (mission, about, purpose)

No LLM call — logic only. See `CalibrationTopicService::inferTopics()`.

---

## File Reference

| Prompt | File |
|--------|------|
| Brand voice inference | `WebsiteScrapingService.php` (inferBrandVoice) |
| Niche inference | `WebsiteScrapingService.php` (inferNiche) |
| Voice analysis | `VoiceAnalysisService.php` (buildAnalysisPrompt, buildSourcePriorityInstructions) |
| Calibration system | `resources/framework-library/Voice-Merge/calibration-post-generator.md` |
| Platform rules | `resources/framework-library/{Platform}/*-platform-rules.md` |
| Frameworks | `resources/framework-library/{Platform}/*-frameworks.md` |
| Niche adaptation | `resources/framework-library/Niche-Adaptations/*.md` |
| Calibration user prompt | `PostGenerationService.php` (buildPostPrompt) |
| Writing examples block | `ContextBuilderService.php` (buildWritingExamplesBlock) — fetches from `social_posts` |
