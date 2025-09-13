# Custom Fonts for EventSphere

This folder contains custom fonts used throughout the EventSphere application.

## Available Fonts

### Primary Fonts (Google Fonts)
- **Playfair Display** - Elegant serif font for headings
- **Inter** - Modern sans-serif for body text
- **Poppins** - Clean sans-serif for UI elements
- **Montserrat** - Geometric sans-serif for accents
- **Roboto** - Readable sans-serif for content

### Font Usage

#### CSS Classes Available:
- `.font-primary` - Poppins (Primary UI font)
- `.font-secondary` - Inter (Secondary text)
- `.font-heading` - Playfair Display (Headings)
- `.font-accent` - Montserrat (Accent text)
- `.font-body` - Roboto (Body text)

#### Specific Font Classes:
- `.font-playfair` - Playfair Display
- `.font-inter` - Inter
- `.font-poppins` - Poppins
- `.font-montserrat` - Montserrat
- `.font-roboto` - Roboto

### Font Loading
All fonts are loaded via Google Fonts CDN in the custom-fonts.css file for optimal performance and reliability.

### Custom Font Integration
To add custom local fonts:
1. Place font files (.woff2, .woff, .ttf) in this directory
2. Add @font-face declarations in custom-fonts.css
3. Create corresponding CSS classes

### Performance Notes
- Fonts are loaded with `display=swap` for better performance
- Only necessary font weights are loaded
- Fonts are preloaded in the HTML head for critical text

### Browser Support
All fonts have fallback support:
- Serif fallback: Georgia, Times, serif
- Sans-serif fallback: Arial, Helvetica, sans-serif
