# Voice Confidence Levels

> Defines how Brainer Pro assesses voice data quality and adjusts the framework-to-voice ratio based on how much content a user has.

---

## The Four Levels

### Level 0: No Content

**Trigger:** User has 0 existing posts on the target platform.

**What the system has:**
- User's Brand Brain (brand DNA, offers, ICP — but no voice data)
- Target platform
- Selected niche

**Generation behavior:**
- Framework provides 90% of structure + tone
- Niche adaptation provides domain vocabulary
- Brand Brain provides topic/angle direction
- Tone defaults to "warm conversational" (the safest neutral)

**What the output looks like:**
- Structurally solid (proven framework)
- Topically relevant (from Brand Brain)
- Voice is generic but professional
- User will need to edit ~40-50% to make it "theirs"

**User-facing message:**
> "We generated these based on proven frameworks for [platform]. Since we don't have examples of your voice yet, you'll want to edit these to match your natural tone. The structure is solid — make the words yours."

---

### Level 1: Minimal Content (1-5 posts)

**Trigger:** User has 1-5 existing posts that the system can analyze.

**What the system extracts:**
- Basic tone direction (formal vs. casual)
- Emoji usage pattern (uses them / doesn't)
- Approximate sentence length
- Capitalization tendency (standard / lowercase / CAPS for emphasis)
- 1-2 vocabulary signals (specific words they repeat)

**Generation behavior:**
- Framework provides 70% of structure
- Voice signals override framework defaults where detected
- Niche adaptation fills domain gaps
- Tone shifts toward detected direction (e.g., if 4/5 posts are casual → lean casual)

**What the output looks like:**
- Good structure (framework-driven)
- Tone is in the right ballpark
- Some vocabulary may feel "off" — not enough data for precision
- User will need to edit ~25-35% to make it "theirs"

**User-facing message:**
> "We analyzed your existing posts and detected some voice patterns. These drafts lean on proven frameworks with your tone layered in. Edit freely — the more you refine, the better we learn your voice."

---

### Level 2: Moderate Content (6-20 posts)

**Trigger:** User has 6-20 existing posts for analysis.

**What the system extracts:**
- Sentence structure patterns (length distribution, fragment usage)
- Vocabulary preferences (words they favor, words they avoid)
- Formatting habits (line breaks, paragraph length, list usage)
- Opening style tendencies (questions vs. statements vs. stories)
- Tone register with confidence (casual/professional/edgy/warm)
- Punctuation patterns (ellipses, dashes, exclamation marks)
- Emoji behavior (type, frequency, placement)

**Generation behavior:**
- Framework provides 40% of structure (scaffolding role)
- Voice patterns fill 50%+ of the output
- Niche adaptation provides 10% (domain terms where voice data is silent)
- Multiple frameworks may be blended based on detected style variety

**What the output looks like:**
- Recognizably "theirs" in tone and vocabulary
- Structure feels natural (framework is invisible)
- Some phrases may feel slightly off
- User will need to edit ~15-20%

**User-facing message:**
> "We had enough of your content to build a solid voice profile. These should sound close to you — edit what feels off and the structure will carry the rest."

---

### Level 3: Rich Content (20+ posts)

**Trigger:** User has 20+ existing posts for analysis.

**What the system extracts:**
- Full Voice Playbook (as produced by Brand Voice Agent)
- Statistical patterns across all voice dimensions
- Content type preferences (which frameworks they naturally gravitate toward)
- Platform-specific voice variations (if posting on multiple platforms)
- Vocabulary frequency map
- Signature phrases and recurring patterns

**Generation behavior:**
- Voice data drives 80%+ of the output
- Framework provides invisible structural reference only
- Niche adaptation is rarely needed (user's own vocabulary is rich enough)
- System can identify which framework best matches the user's natural style

**What the output looks like:**
- Should sound like the user wrote it
- Structure feels organic, not templated
- Vocabulary matches their actual word choices
- User edits ~5-10% (fine-tuning, not rewriting)

**User-facing message:**
> "We've deeply analyzed your voice and writing style. These should sound like you. Light edits only — tweak anything that feels off."

---

## Confidence Level Detection

The system determines confidence level automatically:

```
IF posts_count == 0:
    confidence = 0
ELIF posts_count <= 5:
    confidence = 1
ELIF posts_count <= 20:
    confidence = 2
ELSE:
    confidence = 3
```

**Edge cases:**
- If posts are very short (under 10 words each), treat 10 short posts as equivalent to 5 normal posts
- If posts are in a different language, confidence drops by 1 level
- If posts span more than 2 years, weight recent posts higher (voice evolves)
- If posts are clearly reposts/quotes (not original), exclude from count

---

## Confidence Level in Calibration Post Output

Every set of calibration posts should include:

```
---
CALIBRATION METADATA
Platform: [Threads | LinkedIn | Twitter/X | Substack]
Voice Confidence: [Level 0 | Level 1 | Level 2 | Level 3]
Posts Analyzed: [X]
Frameworks Used: [Framework Name 1, Framework Name 2, ...]
Niche Applied: [Course Creator | Coach | Service Provider | SaaS | Creator | None]
---
```

This metadata helps:
1. The user understand why the posts sound the way they do
2. The system improve over time (track which levels need more editing)
3. The engineer debug generation issues

---

## The Calibration Feedback Loop

Calibration posts aren't just output — they're input for the next round:

```
Round 1: Generate posts at detected confidence level
    ↓
User edits the posts (making them "theirs")
    ↓
Round 2: System analyzes the EDITS to refine voice model
    ↓
Regenerate with improved voice data
    ↓
Repeat until user is satisfied
```

**What edits reveal:**
- Words they changed → vocabulary preferences
- Sentences they shortened → length preference
- Hooks they rewrote → opening style preference
- Emojis they removed/added → emoji behavior
- Tone shifts they made → register preference

Each round of editing effectively increases the confidence level by providing more voice signal. Even a Level 0 user who edits one round of posts becomes Level 1+ for the next round.
