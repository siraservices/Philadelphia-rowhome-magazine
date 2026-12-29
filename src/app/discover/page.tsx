import type { Metadata } from 'next'
import Link from 'next/link'
import CategoryGrid from '@/components/CategoryGrid'
import EventCard from '@/components/EventCard'
import PageShell from '@/components/PageShell'
import { getAllTags, getUpcomingEvents } from '@/lib/mockData'

export const metadata: Metadata = {
  title: 'Discover',
  description: 'Browse sections, topics and upcoming events from Philadelphia RowHome Magazine.',
}

// Rebuild hourly so finished events drop off.
export const revalidate = 3600

export default function DiscoverPage() {
  const upcoming = getUpcomingEvents().slice(0, 3)

  return (
    <PageShell title="Discover" intro="Not sure where to start? Browse by section, topic or date.">
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-8 font-serif text-3xl font-bold">Sections</h2>
          <CategoryGrid />
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-8 font-serif text-3xl font-bold">Topics</h2>
          <ul className="flex flex-wrap gap-3">
            {getAllTags().map((tag) => (
              <li key={tag}>
                <Link
                  href={`/tag/${tag}`}
                  className="block border border-gray-300 bg-white px-4 py-2 transition-colors hover:border-primary-black"
                >
                  #{tag}
                </Link>
              </li>
            ))}
          </ul>
        </div>
      </section>

      {upcoming.length > 0 && (
        <section className="py-12 md:py-16">
          <div className="container-magazine">
            <h2 className="mb-8 font-serif text-3xl font-bold">Coming up</h2>
            <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
              {upcoming.map((event) => (
                <EventCard key={event.id} event={event} />
              ))}
            </div>
          </div>
        </section>
      )}
    </PageShell>
  )
}
