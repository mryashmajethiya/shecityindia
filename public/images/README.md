# Images Folder

This folder contains all static images used throughout the website.

## Folder Structure

Images are organized by category:
- `logos/` - Logo files and brand assets
- `hero/` - Hero/banner images for homepage and landing pages
- `blog/` - Blog post featured images and thumbnails
- `team/` - Team member photos and profile images
- `icons/` - Icon files and graphics
- `backgrounds/` - Background images and textures

## Usage in Next.js

To use images from this folder in your components:

### Basic Usage
```tsx
import Image from 'next/image';

<Image 
  src="/images/your-image.jpg" 
  alt="Description" 
  width={800}
  height={600}
/>
```

### Using Subfolders
```tsx
// Logo
<Image src="/images/logos/logo.png" alt="Logo" width={200} height={50} />

// Hero image
<Image src="/images/hero/banner.jpg" alt="Hero" fill className="object-cover" />

// Blog image
<Image src="/images/blog/post-featured.jpg" alt="Blog post" width={1200} height={600} />

// Team photo
<Image src="/images/team/member.jpg" alt="Team member" width={400} height={400} />
```

## Image Optimization

Next.js automatically optimizes images when using the `Image` component. Make sure to:
- Use appropriate image formats (WebP when possible)
- Provide proper alt text for accessibility
- Set width and height for better performance
- Use the `fill` prop for responsive images with proper `sizes` attribute

