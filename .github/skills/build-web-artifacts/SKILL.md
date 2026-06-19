---
name: build-web-artifacts
description: 'Build high-quality visual web artifacts using HTML/CSS/JavaScript/Vue. Use for creating web pages, landing pages, dashboards, interactive prototypes, HTML slide decks, animated demos, UI mockups, data visualizations, and design systems.'
argument-hint: 'Describe the visual artifact you want to build (e.g., "landing page for SaaS", "interactive chart dashboard", "animated timeline")'
---

# Build Web Artifacts

Create production-ready visual and interactive deliverables: web pages, landing pages, dashboards, interactive prototypes, HTML presentations, animated demos, UI mockups, data visualizations, and design systems.

## When to Use

Activate this skill whenever the request involves a **visual, interactive, or front-end deliverable**:

- **Web Pages & Landing Pages**: Marketing pages, documentation sites, portfolio pages, SaaS landing pages
- **Dashboards & Data Visualization**: Charts, metrics displays, analytics dashboards, real-time data views
- **Interactive Prototypes & UI Mockups**: Wireframes with interactions, design mockups turned interactive, device frame mockups
- **HTML Presentations & Slide Decks**: Animated presentations, keynote-style decks, training materials
- **Animated Demos & Timelines**: CSS/JS animations, interactive timelines, journey visualizations, scroll-driven animations
- **Design Systems & UI Kits**: Component libraries, design documentation with live examples, Storybook-like explorers
- **Converting Design to Code**: Transform Figma mockups, screenshots, or PRDs into functional interactive implementations

**Not applicable**: Pure back-end logic, CLI tools, data-processing scripts, non-visual code tasks, command-line debugging.

## Procedure

### Phase 1: Clarify Requirements
1. **Visual Goal**: What does the final result look like? Get clear on layout, color scheme, and overall aesthetic.
2. **Interactivity Level**: Static page? Click interactions? Real-time updates? Form inputs?
3. **Data/Content**: Dynamic data from API/file? Or static content embedded?
4. **Constraints**: Browser support? Mobile-responsive? Performance targets? Accessibility requirements?
5. **Framework Choice**:
   - **HTML/CSS/JS**: Fast, lightweight, no build step needed
   - **Vue 3**: Component-based, reactive state, medium complexity
   - **React/Next.js**: Complex apps (not covered here, but possible)

### Phase 2: Architecture & Structure
1. **HTML Foundation**: Semantic structure, accessibility attributes (ARIA labels, semantic tags)
2. **CSS Strategy**: 
   - Choose: Tailwind CSS, CSS-in-JS, vanilla CSS, or CSS modules
   - Plan responsive breakpoints (mobile-first or desktop-first)
   - Consider dark mode support
3. **JavaScript/Vue Logic**:
   - State management approach
   - Event handling strategy
   - API integration pattern (if needed)
4. **Asset Organization**: Where do images, fonts, icons go?

### Phase 3: Implementation
1. **Start with Semantic HTML**: Build structure first, style second
2. **Apply Base Styles**: Typography, spacing, colors, layout system
3. **Build Components**: Card, button, form elements, etc.
4. **Add Interactions**: JavaScript event listeners or Vue reactivity
5. **Polish & Animate**: Transitions, micro-interactions, hover states
6. **Test Responsiveness**: Check mobile, tablet, desktop viewports
7. **Performance Audit**: Optimize images, minimize CSS/JS, check Lighthouse score

### Phase 4: Quality Assurance
- **Visual Consistency**: Colors, fonts, spacing align with design system
- **Accessibility**: WCAG AA compliance (keyboard nav, screen readers, color contrast)
- **Cross-Browser**: Test Chrome, Firefox, Safari, Edge
- **Mobile**: Test on real devices or emulators
- **Performance**: Lazy loading images, efficient animations, <3s load time
- **Code Quality**: Clean, maintainable, well-commented code

### Phase 5: Delivery
- **Self-contained**: All CSS/JS inline or in `<style>`/`<script>` tags when possible
- **No External Build Steps**: Avoid build tools unless explicitly requested
- **Preview Ready**: HTML file can be opened directly in browser
- **Documented**: Comments explain complex logic, dependencies listed

## Best Practices

### HTML/CSS Foundations
- Use semantic HTML5 elements (`<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`)
- Mobile-first CSS with progressive enhancement
- Meaningful class names (BEM, or domain-specific naming)
- Minimize inline styles; use `<style>` block for maintainability

### Interactivity & Performance
- Debounce event listeners (scroll, resize, input)
- Use `requestAnimationFrame()` for smooth animations
- Lazy load images with `loading="lazy"`
- Minimize DOM manipulation; batch updates
- Avoid layout thrashing (read-then-write patterns)

### Vue 3 Specifics (When Applicable)
- Use `<script setup>` syntax for cleaner component definitions
- Prefer reactive composition over Options API
- Keep components focused and reusable
- Use `v-show` vs `v-if` strategically (v-show for frequent toggles)
- Profile with Vue DevTools for performance bottlenecks

### Accessibility
- Semantic HTML reduces need for manual ARIA
- Test keyboard navigation (Tab, Enter, Escape)
- Ensure 4.5:1 color contrast ratio for text
- Provide alt text for images
- Use `<label>` elements for form inputs
- Test with screen readers (NVDA, JAWS, VoiceOver)

### Responsive Design
- Set viewport meta tag: `<meta name="viewport" content="width=device-width, initial-scale=1">`
- Define base breakpoints (e.g., 640px, 1024px, 1280px)
- Test actual devices, not just browser dev tools
- Consider touch targets: minimum 44x44 pixels on mobile

## Common Patterns

### Pattern: Dashboard with Real-Time Updates
```javascript
// Fetch data, update DOM reactively
setInterval(() => {
  fetch('/api/metrics')
    .then(r => r.json())
    .then(data => updateChart(data));
}, 5000);
```

### Pattern: Scroll-Driven Animation
```javascript
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('animate-in');
    }
  });
});
document.querySelectorAll('.fade-on-scroll').forEach(el => observer.observe(el));
```

### Pattern: Form with Validation
```html
<form id="contactForm">
  <input type="email" name="email" required aria-label="Email address">
  <button type="submit">Send</button>
</form>
<script>
  document.getElementById('contactForm').addEventListener('submit', (e) => {
    e.preventDefault();
    // Validate and submit
  });
</script>
```

### Pattern: Modal / Dialog
```html
<dialog id="modal">
  <h2>Modal Title</h2>
  <p>Modal content</p>
  <button onclick="document.getElementById('modal').close()">Close</button>
</dialog>
<button onclick="document.getElementById('modal').showModal()">Open</button>
```

## Technology Stack Recommendations

| Use Case | Recommended Stack |
|----------|-------------------|
| Static Landing Page | HTML + Tailwind CSS + Vanilla JS |
| Interactive Dashboard | Vue 3 + Tailwind CSS + Chart.js / Plotly.js |
| Animated Presentation | HTML + CSS Keyframes + GSAP (optional) |
| Component Explorer | Vue 3 + Tailwind CSS + Storybook-like layout |
| Data Visualization | D3.js / Chart.js / Plotly.js + custom styling |
| Micro-interaction Demo | Vanilla JS + CSS Transitions / Animations |

## File Structure Example

```
my-artifact/
├── index.html          # Main page (or index.vue for Vue projects)
├── styles.css          # Or inline <style> block
├── script.js           # Or inline <script> block
├── assets/
│   ├── images/
│   ├── icons/
│   └── fonts/
└── README.md           # Documentation
```

## Checklist Before Delivery

- [ ] Responsive on mobile (375px), tablet (768px), desktop (1920px)
- [ ] All interactive elements keyboard-accessible
- [ ] No console errors or warnings
- [ ] Images optimized and properly sized
- [ ] CSS/JS minified (if applicable)
- [ ] Accessibility score ≥ 90 on Lighthouse
- [ ] Performance score ≥ 90 on Lighthouse
- [ ] Cross-browser tested (Chrome, Firefox, Safari)
- [ ] Loading time < 3 seconds on 4G network
- [ ] Code comments explain non-obvious logic
- [ ] Dark mode works (if applicable)
- [ ] Links, buttons, forms all functional

## Example Prompts to Try This Skill

- "Create a beautiful SaaS landing page with hero section, features, pricing, and CTA"
- "Build an interactive dashboard showing real-time sales metrics with charts"
- "Design a data visualization comparing COVID-19 trends across countries"
- "Make an HTML slide deck presentation on web performance optimization"
- "Create an animated timeline component for a company's history"
- "Convert this Figma mockup into a working interactive prototype"
- "Build a design system explorer showing buttons, cards, forms, and modals"
- "Create an animated loading spinner collection with CSS"

## Related Customizations to Create Next

- **File instructions** (`.instructions.md`) for Vue component conventions specific to your project
- **Hooks** to auto-format generated HTML/CSS/JS or enforce Lighthouse thresholds
- **Prompt** templates for frequently-requested artifact types (e.g., "landing page generator")
