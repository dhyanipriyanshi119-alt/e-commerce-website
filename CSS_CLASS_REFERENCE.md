# Modern Header - CSS Classes & HTML Reference

## Complete Class Structure

### Header & Navigation Classes

```
.modern-header              - Main header wrapper (sticky)
├── .navbar                 - Navigation bar container
│   └── .nav-content        - Flexbox container for nav items
│       ├── .logo-section   - Logo wrapper
│       │   └── .logo       - Logo link
│       │       ├── .logo-icon     - Sparkle emoji
│       │       └── .logo-text     - Brand name with gradient
│       │
│       ├── .nav-menu       - Navigation links container
│       │   └── .nav-link   - Individual nav link
│       │       ├── active  - Current page marker
│       │       └── ::after - Underline animation
│       │
│       └── .cart-icon-wrapper  - Cart container
│           ├── .cart-icon       - Cart link with icon
│           │   └── svg          - Cart SVG icon
│           └── .cart-badge      - Badge counter (animation: pulse)

└── .category-dashboard    - Category section
    └── .container
        ├── .dashboard-header
        │   ├── h2          - "Browse Collections"
        │   └── p           - Subtitle
        │
        ├── .category-icons-grid  - Grid of category cards
        │   └── .category-card    - Individual category
        │       ├── .category-card-inner
        │       │   ├── .category-card-icon   - Emoji icon
        │       │   └── .category-card-content
        │       │       ├── h3                - Category name
        │       │       └── p                 - Description
        │       │
        │       └── .category-card-hover  - "Shop Now" button
        │           (animates on hover)
        │
        └── .quick-filter   - Filter buttons container
            └── .filter-btn - Individual filter button
                ├── active  - Active state
                └── (data-filter attribute)
```

---

## CSS Class Reference

### `.modern-header`
```css
Properties:
- position: sticky (stays at top on scroll)
- top: 0
- z-index: 100 (above other content)
- box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08)
- background-color: white
```

### `.navbar`
```css
Properties:
- padding: 1.2rem 0
- border-bottom: 1px solid #f0f0f0
- background: linear-gradient(to right, white, #fafafa)
```

### `.nav-content`
```css
Properties:
- display: flex
- justify-content: space-between
- align-items: center
- gap: 2rem
```

### `.logo`
```css
Properties:
- display: flex
- gap: 0.75rem
- font-size: 1.8rem
- font-weight: 700
- transition: all 0.3s ease
- Hover: transform translateY(-2px), background #f5f5f5
```

### `.logo-icon`
```css
Properties:
- font-size: 1.8rem
- transition: transform 0.3s ease
- Hover: transform rotate(15deg) scale(1.1)
```

### `.logo-text`
```css
Properties:
- background: linear-gradient(135deg, #667eea, #764ba2)
- -webkit-background-clip: text
- -webkit-text-fill-color: transparent
```

### `.nav-link`
```css
Properties:
- color: #555
- font-weight: 500
- font-size: 1rem
- transition: all 0.3s ease
- position: relative (for ::after underline)
- ::after creates animated underline

Hover Effects:
- color: #667eea
- ::after width: 100% (underline appears)
```

### `.cart-icon`
```css
Properties:
- display: flex
- width: 48px
- height: 48px
- border-radius: 12px
- background: linear-gradient(135deg, #f5f7fa, #e8eef5)
- transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1)

Hover Effects:
- background: linear-gradient(135deg, #667eea, #764ba2)
- transform: scale(1.1) translateY(-4px)
- color: white
- box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4)
```

### `.cart-badge`
```css
Properties:
- position: absolute
- top: -8px
- right: -8px
- width: 28px
- height: 28px
- background: linear-gradient(135deg, #ff6b6b, #ee5a6f)
- border-radius: 50%
- border: 2px solid white
- animation: pulse 2s infinite
- box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4)
```

### `.category-dashboard`
```css
Properties:
- background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 0%, #f5f7fa 100%)
- padding: 3rem 0
- border-top: 1px solid #e8e8e8
```

### `.dashboard-header`
```css
Properties:
- text-align: center
- margin-bottom: 2.5rem

h2:
- font-size: 2rem
- color: #2c3e50
- font-weight: 700

p:
- font-size: 1.1rem
- color: #7f8c8d
```

### `.category-icons-grid`
```css
Properties:
- display: grid
- grid-template-columns: repeat(auto-fit, minmax(280px, 1fr))
- gap: 2rem
```

### `.category-card`
```css
Properties:
- background: white
- border: none
- border-radius: 16px
- padding: 2rem 1.5rem
- cursor: pointer
- box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08)
- min-height: 200px
- position: relative
- overflow: hidden
- display: flex
- flex-direction: column
- align-items: center
- justify-content: center
- transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1)

Hover Effects:
- transform: translateY(-12px) scale(1.02)
- box-shadow: 0 12px 30px rgba(102, 126, 234, 0.25)
- ::before (gradient overlay) opacity: 1
- .category-card-inner: translateY(-20px)
- .category-card-icon: scale(1.3) rotate(8deg)
- .category-card-hover: translateY(0) (slides up)
```

### `.category-card::before`
```css
Properties:
- position: absolute
- top: 0, left: 0, right: 0, bottom: 0
- background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1))
- opacity: 0 (shows on hover)
- transition: opacity 0.4s ease
- z-index: 1
```

### `.category-card-inner`
```css
Properties:
- display: flex
- flex-direction: column
- gap: 1rem
- position: relative
- z-index: 2
- transition: transform 0.4s ease
```

### `.category-card-icon`
```css
Properties:
- font-size: 4rem
- transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1)
- filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1))

Hover: transform scale(1.3) rotate(8deg)
```

### `.category-card-content h3`
```css
Properties:
- font-size: 1.3rem
- color: #2c3e50
- font-weight: 700
- transition: color 0.4s ease

Hover: color #667eea
```

### `.category-card-content p`
```css
Properties:
- color: #95a5a6
- font-size: 0.95rem
- transition: color 0.4s ease

Hover: color #667eea, opacity 0.8
```

### `.category-card-hover`
```css
Properties:
- position: absolute
- bottom: 0, left: 0, right: 0
- background: linear-gradient(135deg, #667eea, #764ba2)
- color: white
- padding: 1rem
- text-align: center
- font-weight: 600
- transform: translateY(100%) (starts hidden)
- transition: transform 0.4s ease

Hover: translateY(0) (slides into view)
```

### `.quick-filter`
```css
Properties:
- display: flex
- gap: 1rem
- justify-content: center
- flex-wrap: wrap
- padding-top: 1.5rem
- border-top: 1px solid rgba(0, 0, 0, 0.1)
```

### `.filter-btn`
```css
Properties:
- padding: 0.7rem 1.5rem
- border: 2px solid #ddd
- background: white
- color: #555
- border-radius: 25px (pill shape)
- cursor: pointer
- font-weight: 600
- font-size: 0.95rem
- box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06)
- transition: all 0.3s ease

Hover:
- border-color: #667eea
- color: #667eea
- box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2)
- transform: translateY(-2px)

.active:
- background: linear-gradient(135deg, #667eea, #764ba2)
- color: white
- border-color: transparent
- box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4)
```

---

## Animation Keyframes

### `@keyframes pulse`
```css
0%, 100% {
    box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
}
50% {
    box-shadow: 0 4px 20px rgba(255, 107, 107, 0.6);
}

Applied to: .cart-badge
Duration: 2s infinite
```

### `@keyframes fadeIn`
```css
from {
    opacity: 0;
    transform: translateY(10px);
}
to {
    opacity: 1;
    transform: translateY(0);
}

Applied to: Filtered product cards
Duration: 0.4s - 0.5s ease
```

---

## Responsive Breakpoints

### Desktop (1024px and above)
- Full navigation menu visible
- 3-column category grid
- Full-sized icons (4rem)
- All features active

### Tablet (768px - 1023px)
- Optimized spacing
- 2-3 column flexible grid
- Slightly smaller icons (3.5rem)
- Navigation menu hidden (can be enhanced)

### Mobile (480px - 767px)
- Single column layout
- Smaller icons (3rem)
- Stacked buttons
- Touch-optimized sizing

### Small Mobile (Below 480px)
- Very compact layout
- Minimal padding
- Icon size: 2.5rem
- Full-width elements

---

## Data Attributes

```html
<!-- Category cards -->
data-category="Summer"
data-category="Winter"
data-category="Cosmetics"

<!-- Filter buttons -->
data-filter="all"
data-filter="Summer"
data-filter="Winter"
data-filter="Cosmetics"

<!-- Product cards -->
data-category="Summer"  (used for filtering)
```

---

## JavaScript Functions

```javascript
// Main filtering function
filterByCategory(category)  // Called on button/card click

// Product filtering
filterProducts(category)    // Shows/hides products with animation

// Called automatically on page load
document.addEventListener('DOMContentLoaded', ...)
```

---

## Color Variables

```css
/* Primary Brand Colors */
#667eea  (primary blue)
#764ba2  (secondary purple)

/* Background Colors */
#ffffff  (white)
#f5f7fa  (light blue-gray)
#c3cfe2  (gray-blue gradient)
#fafafa  (off-white)

/* Text Colors */
#2c3e50  (dark blue-gray)
#555    (medium gray)
#7f8c8d  (light gray)
#95a5a6  (lighter gray)

/* Accent Colors */
#ff6b6b  (red start)
#ee5a6f  (red end)
```

---

## Shadow System

```css
/* Subtle shadows */
0 2px 8px rgba(0, 0, 0, 0.06)   /* Light */
0 4px 15px rgba(0, 0, 0, 0.08)  /* Standard */

/* Enhanced shadows */
0 8px 20px rgba(102, 126, 234, 0.4)   /* Hover */
0 12px 30px rgba(102, 126, 234, 0.25) /* Large hover */

/* Badge shadows */
0 4px 12px rgba(255, 107, 107, 0.4)   /* Normal */
0 4px 20px rgba(255, 107, 107, 0.6)   /* Pulse peak */
```

---

**Last Updated**: April 30, 2026
