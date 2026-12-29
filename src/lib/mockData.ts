import { Article, Author, Category, Event } from '@/types'
import { stories } from '@/lib/stories'
import { calculateReadTime } from '@/lib/utils'

export const authors: Author[] = [
  {
    id: 'staff',
    name: 'RowHome Staff',
    bio: 'Stories from the Philadelphia RowHome Magazine team',
  },
]

export const categories: Category[] = [
  { id: '1', name: 'Food & Dining', slug: 'menu', color: '#FF0000' },
  { id: '2', name: 'Real Estate', slug: 'real-estate', color: '#7FADA9' },
  { id: '3', name: 'Arts & Culture', slug: 'arts', color: '#FF0000' },
  { id: '4', name: 'Life', slug: 'life', color: '#FF0000' },
  { id: '5', name: 'Business', slug: 'business', color: '#7FADA9' },
  { id: '6', name: 'Health', slug: 'health', color: '#FF0000' },
  { id: '7', name: 'Weddings', slug: 'weddings', color: '#7FADA9' },
]

const articleDetails: Omit<Article, 'content' | 'readTime'>[] = [
  {
    id: '1',
    title: 'Skinny CHEESESTEAKS: A Healthier Take on Philly\'s Classic',
    slug: 'skinny-cheesesteaks-healthier-philly-classic',
    excerpt: 'Leaner beef, more vegetables and sharper cheese: how to make a lighter version of the city\'s favorite sandwich at home without losing what makes it great.',
    featuredImage: '/images/stories/cheesesteak.jpg',
    imageAlt: 'Cheesesteak with peppers, onions and arugula on a seeded roll',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[0],
    tags: ['food', 'health', 'philadelphia', 'cheesesteak'],
    publishedAt: '2026-12-29T15:00:00Z',
    featured: true,
    status: 'published',
  },
  {
    id: '2',
    title: 'A TRIBUTE TO FAMILY TRADITIONS: Passing Down Stories Through Food',
    slug: 'tribute-family-traditions-food-stories',
    excerpt: 'Family recipes keep heritage alive in Philadelphia kitchens. Here is why they matter, and how to save yours before the index card fades.',
    featuredImage: '/images/stories/family-kitchen.jpg',
    imagePosition: '50% 12%',
    imageAlt: 'A grandmother, mother and adult granddaughter rolling gnocchi at a kitchen table',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[3],
    tags: ['family', 'tradition', 'culture', 'food'],
    publishedAt: '2026-12-28T15:00:00Z',
    featured: true,
    status: 'published',
  },
  {
    id: '3',
    title: 'The Rise of Boutique Real Estate in Fishtown',
    slug: 'boutique-real-estate-fishtown-rise',
    excerpt: 'Former industrial buildings are finding new life as small, distinctive homes. What draws people to them, and what to check before you buy.',
    featuredImage: '/images/stories/loft.jpg',
    imageAlt: 'Loft apartment with brick walls, timber beams and tall factory windows',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[1],
    tags: ['real-estate', 'fishtown', 'development', 'architecture'],
    publishedAt: '2026-12-27T15:00:00Z',
    featured: false,
    status: 'published',
  },
  {
    id: '4',
    title: 'Street Art Renaissance: Murals Transforming Philadelphia',
    slug: 'street-art-renaissance-murals-philadelphia',
    excerpt: 'How an effort to clean up graffiti helped turn Philadelphia\'s blank rowhome walls into a citywide gallery, and how to go see it.',
    featuredImage: '/images/stories/mural.jpg',
    imageAlt: 'Mural of flowers and birds on the side of a brick rowhome',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[2],
    tags: ['art', 'murals', 'culture', 'community'],
    publishedAt: '2026-12-26T15:00:00Z',
    featured: false,
    status: 'published',
  },
  {
    id: '5',
    title: 'Small Business Spotlight: Coffee Roasters Leading the Local Movement',
    slug: 'small-business-coffee-roasters-local-movement',
    excerpt: 'What small-batch roasters really do, why they matter to a neighborhood, and how to be a better coffee customer.',
    featuredImage: '/images/stories/coffee-roaster.jpg',
    imagePosition: '50% 8%',
    imageAlt: 'A coffee roaster checking beans in the cooling tray of a drum roaster',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[4],
    tags: ['business', 'coffee', 'entrepreneurship', 'local'],
    publishedAt: '2026-12-25T15:00:00Z',
    featured: false,
    status: 'published',
  },
  {
    id: '6',
    title: 'Wellness Wednesday: Yoga Studios Bringing Zen to Urban Living',
    slug: 'wellness-yoga-studios-zen-urban-living',
    excerpt: 'Curious about yoga but never made it through the door? A beginner\'s guide to finding a quiet hour in a loud city.',
    featuredImage: '/images/stories/yoga.jpg',
    imagePosition: '50% 22%',
    imageAlt: 'Five adults seated on yoga mats in a brick-walled studio',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[5],
    tags: ['health', 'wellness', 'yoga', 'mindfulness'],
    publishedAt: '2026-12-24T15:00:00Z',
    featured: false,
    status: 'published',
  },
  {
    id: '7',
    title: 'The Stoop Wedding: Getting Married on Your Own Block',
    slug: 'stoop-wedding-getting-married-on-your-block',
    excerpt: 'Marble steps, string lights and neighbors who already feel like family. How to plan a wedding on a South Philadelphia block, from the license to the cleanup.',
    featuredImage: '/images/stories/wedding-stoop.jpg',
    imagePosition: '50% 12%',
    imageAlt: 'Newlyweds laughing on the marble steps of a brick rowhome as neighbors applaud',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[6],
    tags: ['weddings', 'south-philadelphia', 'planning', 'neighborhood'],
    publishedAt: '2026-12-23T15:00:00Z',
    featured: false,
    status: 'published',
  },
  {
    id: '8',
    title: 'The Cookie Tray: A South Philly Wedding Tradition',
    slug: 'south-philly-wedding-cookie-tray',
    excerpt: 'The cake gets the photograph, but the cookies get eaten. What to put on the tray, how many to make, and how to share the baking.',
    featuredImage: '/images/stories/wedding-table.jpg',
    imageAlt: 'Reception table with candles, flowers and a large tray of Italian cookies',
    imageCredit: 'AI-generated image',
    author: authors[0],
    category: categories[6],
    tags: ['weddings', 'food', 'tradition', 'baking'],
    publishedAt: '2026-12-22T15:00:00Z',
    featured: false,
    status: 'published',
  },
]

export const mockArticles: Article[] = articleDetails.map((article) => ({
  ...article,
  content: stories[article.slug],
  readTime: calculateReadTime(stories[article.slug]),
}))

// Real public events. Details were checked on the official pages on December 29, 2026.
export const events: Event[] = [
  {
    id: 'mummers-parade-2027',
    title: 'Mummers Parade',
    description: 'String bands, comics and fancy costumes strut down Broad Street on New Year\'s Day.',
    details: [
      'The parade starts at City Hall at 9 a.m. and heads south on Broad Street to Washington Avenue. It usually wraps up around 7 p.m.',
      'Watching from the street is free. Seats in the City Hall viewing area need a ticket, and so do the Fancy Brigade Finale shows at the Pennsylvania Convention Center at 11:30 a.m. and 5 p.m.',
      'Broad Street closes to traffic along the route, so take SEPTA if you can. Trains and buses run on a Sunday schedule on New Year\'s Day.',
    ],
    date: '2027-01-01',
    time: '9 a.m. to about 7 p.m.',
    location: 'Broad Street, City Hall to Washington Avenue',
    image: '/images/sections/rowhomes-morning.jpg',
    imageAlt: 'Brick rowhomes with painted doors and marble steps',
    url: 'https://www.visitphilly.com/things-to-do/events/the-mummers-parade/',
    category: 'Community',
  },
  {
    id: 'restaurant-week-winter-2027',
    title: 'Center City District Restaurant Week',
    description: 'Two weeks of fixed-price lunches and dinners at restaurants across Center City.',
    details: [
      'Three-course dinners are $45 or $60, and two-course lunches are $20.',
      'Menus and days vary by restaurant, and some don\'t take part on Saturdays. Check the official list before you book.',
    ],
    date: '2027-01-24',
    endDate: '2027-02-06',
    time: 'Lunch and dinner, varies by restaurant',
    location: 'Center City',
    image: '/images/events/restaurant.jpg',
    imageAlt: 'Diners at candlelit tables beside a brick wall',
    url: 'https://centercityphila.org/explore-center-city/ccd-restaurant-week',
    category: 'Food',
  },
  {
    id: 'first-friday-february-2027',
    title: 'First Friday in Old City',
    description: 'Old City galleries and shops stay open late on the first Friday of every month.',
    details: [
      'Galleries open their doors for new exhibitions, and many shops and restaurants run special programs.',
      'Hours vary by venue. The Old City District lists what\'s on each month.',
    ],
    date: '2027-02-05',
    time: 'Evening, hours vary by venue',
    location: 'Old City',
    image: '/images/events/gallery-night.jpg',
    imageAlt: 'Visitors looking at paintings in a gallery',
    url: 'https://www.oldcitydistrict.org/first-friday',
    category: 'Arts',
  },
]

// Events that haven't finished yet, by the date in Philadelphia.
export function getUpcomingEvents(): Event[] {
  const today = new Date().toLocaleDateString('en-CA', { timeZone: 'America/New_York' })
  return events
    .filter((event) => (event.endDate ?? event.date) >= today)
    .sort((a, b) => a.date.localeCompare(b.date))
}

export function getArticlesByTag(tag: string): Article[] {
  return mockArticles.filter((article) => article.tags.includes(tag))
}

export function getArticlesByAuthor(authorId: string): Article[] {
  return mockArticles.filter((article) => article.author.id === authorId)
}

export function getAllTags(): string[] {
  return Array.from(new Set(mockArticles.flatMap((article) => article.tags))).sort()
}

export function getFeaturedArticles(): Article[] {
  return mockArticles.filter(article => article.featured)
}

export function getArticlesByCategory(categorySlug: string): Article[] {
  return mockArticles.filter(article => article.category.slug === categorySlug)
}

export function getLatestArticles(limit: number = 6): Article[] {
  return mockArticles
    .sort((a, b) => new Date(b.publishedAt).getTime() - new Date(a.publishedAt).getTime())
    .slice(0, limit)
}
