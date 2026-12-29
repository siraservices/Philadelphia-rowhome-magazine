import { type ClassValue, clsx } from 'clsx'
import { format, parseISO } from 'date-fns'

export function cn(...inputs: ClassValue[]) {
  return clsx(inputs)
}

export function formatDate(date: string | Date): string {
  const d = new Date(date)
  return d.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

export function formatDateRelative(date: string | Date): string {
  const d = new Date(date)
  const now = new Date()
  const diffInDays = Math.floor((now.getTime() - d.getTime()) / (1000 * 60 * 60 * 24))
  
  if (diffInDays === 0) return 'Today'
  if (diffInDays === 1) return 'Yesterday'
  if (diffInDays < 7) return `${diffInDays} days ago`
  if (diffInDays < 30) return `${Math.floor(diffInDays / 7)} weeks ago`
  if (diffInDays < 365) return `${Math.floor(diffInDays / 30)} months ago`
  return `${Math.floor(diffInDays / 365)} years ago`
}

export function slugify(text: string): string {
  return text
    .toLowerCase()
    .replace(/[^\w\s-]/g, '')
    .replace(/[\s_-]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

export function truncateText(text: string, maxLength: number): string {
  if (text.length <= maxLength) return text
  return text.substring(0, maxLength).replace(/\s+\w*$/, '') + '...'
}

export function calculateReadTime(content: string): number {
  const wordsPerMinute = 200
  const words = content.trim().split(/\s+/).length
  return Math.ceil(words / wordsPerMinute)
}

export function generateExcerpt(content: string, maxLength: number = 160): string {
  // Remove HTML tags if any
  const cleanContent = content.replace(/<[^>]*>/g, '')
  return truncateText(cleanContent, maxLength)
}

export function debounce<T extends (...args: any[]) => any>(
  func: T,
  delay: number
): (...args: Parameters<T>) => void {
  let timeoutId: ReturnType<typeof setTimeout>
  return (...args: Parameters<T>) => {
    clearTimeout(timeoutId)
    timeoutId = setTimeout(() => func.apply(null, args), delay)
  }
}

export function isValidEmail(email: string): boolean {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

export function getImageDimensions(layout: string): { width: number; height: number } {
  switch (layout) {
    case 'featured':
      return { width: 1200, height: 800 }
    case 'large':
      return { width: 800, height: 600 }
    case 'grid':
      return { width: 600, height: 400 }
    case 'list':
      return { width: 300, height: 200 }
    case 'minimal':
      return { width: 400, height: 250 }
    default:
      return { width: 600, height: 400 }
  }
}

// Dates like 2027-01-24 are read as local days, so they never slip back a day.
export function formatEventDates(date: string, endDate?: string): string {
  const start = format(parseISO(date), 'MMM d, yyyy')
  if (!endDate) return start
  return `${format(parseISO(date), 'MMM d')} – ${format(parseISO(endDate), 'MMM d, yyyy')}`
}
