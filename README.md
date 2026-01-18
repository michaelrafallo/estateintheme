# Estatein WordPress Theme

A premium, high-quality WordPress theme designed specifically for real estate websites. Features modern design, responsive layout, optimized performance, and security best practices.

## Features

- **Modern Design**: Clean, professional design optimized for real estate businesses
- **Fully Responsive**: Works seamlessly on all devices (desktop, tablet, mobile)
- **Performance Optimized**: Fast loading times with optimized assets and code
- **Security Hardened**: Follows WordPress security best practices
- **SEO Friendly**: Built with SEO best practices in mind
- **Custom Post Type**: Built-in "Property" post type for property listings
- **Widget Ready**: Multiple widget areas for customization
- **Translation Ready**: Fully prepared for translation
- **Customizer Support**: Easy customization through WordPress Customizer

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Installation

1. Upload the `estatein` folder to `/wp-content/themes/` directory
2. Activate the theme through the 'Appearance' menu in WordPress
3. Go to Appearance > Menus to set up your navigation menu
4. Go to Appearance > Customize to configure theme options

## Theme Setup

### Navigation Menus

The theme supports two menu locations:
- **Primary Menu**: Main navigation menu in the header
- **Footer Menu**: Footer navigation menu

To set up menus:
1. Go to Appearance > Menus
2. Create a new menu or select an existing one
3. Assign it to the "Primary Menu" location

### Custom Logo

1. Go to Appearance > Customize > Site Identity
2. Click "Select Logo" to upload your logo
3. Recommended size: 150x35px

### Property Post Type

The theme includes a custom "Property" post type. To add properties:
1. Go to Properties > Add New
2. Add property details including:
   - Title
   - Description
   - Featured Image
   - Custom Fields (Bedrooms, Bathrooms, Price, Property Type)

### Widget Areas

The theme includes two widget areas:
- **Sidebar**: Main sidebar widget area
- **Footer Widget Area**: Footer widget area

## Customization

### Theme Options

The theme supports various customization options through the WordPress Customizer:
- Site Identity (Logo, Site Title, Tagline)
- Colors
- Header Settings
- Footer Settings

### Custom Fields for Properties

When creating/editing a property, you can add custom fields:
- `_property_bedrooms`: Number of bedrooms
- `_property_bathrooms`: Number of bathrooms
- `_property_price`: Property price
- `_property_type`: Type of property (Villa, Apartment, House, etc.)

## File Structure

```
estatein/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── main.js
├── template-parts/
│   ├── content.php
│   ├── content-property.php
│   ├── content-search.php
│   ├── featured-properties.php
│   └── hero-section.php
├── 404.php
├── archive.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── README.md
├── search.php
└── single.php
```

## Security Features

- All output is properly escaped
- Input is sanitized
- Nonces for form submissions
- Removed WordPress version from head
- Disabled XML-RPC
- Removed unnecessary header links

## Performance Optimizations

- Proper script/style enqueueing
- Deferred JavaScript loading
- Optimized asset loading
- Resource hints for external resources
- Lazy loading support

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Support

For support, feature requests, or bug reports, please contact the theme developer.

## Changelog

### Version 1.0.0
- Initial release
- Custom Property post type
- Responsive design
- Security features
- Performance optimizations

## License

This theme is licensed under the GNU General Public License v2 or later.

## Credits

- Font: Urbanist (Google Fonts)
- Icons: Custom SVG icons
- Images: Unsplash (for demo purposes)
