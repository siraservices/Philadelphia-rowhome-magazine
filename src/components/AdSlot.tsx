import Image from 'next/image'
import Link from 'next/link'

interface AdSlotProps {
  position: string
  size: '300x250' | '728x90' | '320x50' | '300x600' | 'responsive'
  style?: 'native' | 'banner'
  section?: string
  className?: string
}

interface Promo {
  href: string
  image: string
  headline: string
  text: string
  cta: string
}

// RowHome's own promos. They fill every ad slot until paid ads are booked.
const promos = {
  subscribe: {
    href: '/subscribe',
    image: '/images/promos/stoop-reader.jpg',
    headline: 'RowHome, right on your stoop',
    text: 'One year, four print issues, $16.',
    cta: 'Subscribe',
  },
  newsletter: {
    href: '/subscribe',
    image: '/images/promos/morning-table.jpg',
    headline: 'Good with coffee',
    text: 'Philadelphia stories in our free newsletter.',
    cta: 'Sign up free',
  },
  'real-estate': {
    href: '/real-estate',
    image: '/images/promos/rowhomes-dusk.jpg',
    headline: 'Know the block before you buy',
    text: 'Neighborhoods, old buildings and the questions to ask.',
    cta: 'Read Real Estate',
  },
  menu: {
    href: '/menu',
    image: '/images/sections/market.jpg',
    headline: 'What’s for dinner, Philly?',
    text: 'Recipes, traditions and the city’s favorite sandwich.',
    cta: 'Read Menu',
  },
  arts: {
    href: '/arts',
    image: '/images/sections/mosaic.jpg',
    headline: 'The city is the gallery',
    text: 'Murals, mosaics and the stories behind the walls.',
    cta: 'Read Arts',
  },
  weddings: {
    href: '/weddings',
    image: '/images/stories/wedding-table.jpg',
    headline: 'Getting married in the neighborhood?',
    text: 'Stoop ceremonies, cookie trays and advice for the big day.',
    cta: 'Read Weddings',
  },
} satisfies Record<string, Promo>

type PromoKey = keyof typeof promos

// First choice for each position, then a fallback for the section it promotes.
const placements: Record<string, [PromoKey, PromoKey]> = {
  'top-banner': ['subscribe', 'newsletter'],
  'mobile-banner-top': ['subscribe', 'newsletter'],
  'sidebar-top': ['newsletter', 'subscribe'],
  'in-stream-1': ['weddings', 'arts'],
  'sidebar-middle': ['subscribe', 'newsletter'],
  'mid-page-banner': ['real-estate', 'arts'],
  'sidebar-bottom': ['arts', 'menu'],
  'in-stream-2': ['menu', 'arts'],
  'bottom-banner': ['menu', 'weddings'],
}

// Full class names, because Tailwind drops styles for names built at runtime.
const sizeClasses: Record<AdSlotProps['size'], string> = {
  '300x250': 'promo-300x250',
  '728x90': 'promo-728x90',
  '320x50': 'promo-320x50',
  '300x600': 'promo-300x600',
  responsive: 'promo-responsive',
}

function getPromo(position: string, section?: string): Promo {
  const [first, fallback] = placements[position.replace(/-mobile$/, '')] ?? placements['top-banner']
  return promos[first === section ? fallback : first]
}

export default function AdSlot({
  position,
  size,
  style = 'banner',
  section,
  className = '',
}: AdSlotProps) {
  const promo = getPromo(position, section)

  return (
    <aside
      aria-label="From RowHome"
      className={`ad-container ${style === 'native' ? 'ad-native' : 'ad-banner'} ${className}`}
    >
      <Link href={promo.href} className={`promo ${sizeClasses[size]} group`}>
        {size !== '320x50' && (
          <span className="promo-image">
            <Image
              src={promo.image}
              alt=""
              fill
              sizes={size === 'responsive' ? '(min-width: 768px) 50vw, 100vw' : '300px'}
              className="object-cover transition-transform duration-300 group-hover:scale-105"
            />
          </span>
        )}
        <span className="promo-body">
          {size !== '320x50' && size !== '728x90' && (
            <span className="promo-label">From RowHome</span>
          )}
          <span className="promo-headline">{promo.headline}</span>
          <span className="promo-text">{promo.text}</span>
          <span className="promo-cta">{promo.cta}</span>
        </span>
      </Link>
    </aside>
  )
}
