# Framework Library — Brainer Pro

## What This Is

A library of **40 proven post frameworks** across 4 platforms, with **5 niche adaptation files** and a **voice merge system** — designed to generate calibration posts for Brainer Pro users who don't have enough existing content for robust voice analysis.

## When It's Used

Brainer Pro scrapes a user's existing content to analyze their voice. When a user has little or no content history, this framework library provides the structural scaffolding for generating calibration posts that still perform well on each platform.

---

## File Inventory

### Platform Frameworks (8 files)

| Platform | Frameworks File | Platform Rules File | Framework Count |
|----------|----------------|--------------------|----|
| Threads | `Threads/threads-frameworks.md` | `Threads/threads-platform-rules.md` | 10 |
| LinkedIn | `LinkedIn/linkedin-frameworks.md` | `LinkedIn/linkedin-platform-rules.md` | 10 |
| Twitter/X | `Twitter-X/twitter-x-frameworks.md` | `Twitter-X/twitter-x-platform-rules.md` | 10 |
| Substack | `Substack/substack-frameworks.md` | `Substack/substack-platform-rules.md` | 10 (8 newsletter + 2 Notes) |

### Niche Adaptations (5 files)

| Niche | File | Who It Covers |
|-------|------|--------------|
| Course Creator | `Niche-Adaptations/course-creator.md` | Course/template/membership sellers |
| Coach/Consultant | `Niche-Adaptations/coach-consultant.md` | Business coaches, consultants, advisors |
| Service Provider | `Niche-Adaptations/service-provider.md` | Freelancers, agencies, done-for-you |
| SaaS Builder | `Niche-Adaptations/saas-builder.md` | Indie hackers, micro-SaaS founders |
| Creator/Personal Brand | `Niche-Adaptations/creator-personal-brand.md` | Newsletter creators, YouTubers, community builders |

### Voice Merge System (3 files)

| File | Purpose |
|------|---------|
| `Voice-Merge/merge-logic.md` | Priority cascade, override rules, conflict resolution |
| `Voice-Merge/confidence-levels.md` | How voice data amount maps to framework usage (Levels 0-3) |
| `Voice-Merge/calibration-post-generator.md` | System prompt for the AI that generates calibration posts |

### Research (1 file)

| File | Purpose |
|------|---------|
| `Research/research-log.md` | Sources, methodology, and evidence base |

---

## How the System Works

```
User signs up for Brainer Pro
    ↓
System scrapes their existing content (if any)
    ↓
Brand Voice Agent analyzes voice → outputs Voice Playbook + confidence level
    ↓
If confidence < 3:
    Load framework library for target platform
    Load niche adaptation for user's niche
    ↓
    Merge voice data + framework + niche vocab using priority cascade
    ↓
    Generate calibration posts
    ↓
    User edits posts → edits become voice signal for next round
```

### Priority Cascade (merge-logic.md)

1. **Platform rules** — always applied (word count, formatting)
2. **Voice data** — overrides framework defaults when available
3. **Framework structure** — fills gaps left by missing voice data
4. **Niche vocabulary** — fills domain-specific language gaps

### Confidence Levels (confidence-levels.md)

| Level | Posts Available | Framework Role | Expected User Editing |
|-------|---------------|----------------|----------------------|
| 0 | None | Primary structure | ~40-50% |
| 1 | 1-5 | Primary with voice overrides | ~25-35% |
| 2 | 6-20 | Background scaffolding | ~15-20% |
| 3 | 20+ | Invisible reference | ~5-10% |

---

## Framework Format

Every framework follows this structure:

```
FRAMEWORK: [Name]
Content Purpose: [Visibility | Authority | Conversion | Engagement | Relationship | Proof]
Psychological Trigger: [Curiosity Gap | Social Proof | Contrarian | Identity | Urgency | Relief | Aspiration]

Structure:
  Hook → Body → Close

Example (Research-Based)
Example (Digital Product Creator Niche)

Voice Merge Notes:
  What stays constant / What voice fills / Low voice data behavior

Best For / Avoid When / Engagement Pattern
```

---

## Maintenance

- **Add new frameworks** when new platform patterns emerge
- **Update platform rules** when algorithm changes are announced
- **Add niche files** when a new user segment becomes significant
- **Review quarterly** against performance data from Brainer Pro users

---

**Created:** February 16, 2026
**Total files:** 17
**Total frameworks:** 40
