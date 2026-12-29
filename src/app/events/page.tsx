import type { Metadata } from 'next'
import EventCard from '@/components/EventCard'
import PageShell from '@/components/PageShell'
import { mailto } from '@/lib/magazine'
import { getUpcomingEvents } from '@/lib/mockData'

export const metadata: Metadata = {
  title: 'Events',
  description: 'Upcoming events in South Philadelphia and around the city.',
}

// Rebuild hourly so finished events drop off.
export const revalidate = 3600

const calendars = [
  {
    name: 'Visit Philadelphia',
    href: 'https://www.visitphilly.com/things-to-do/events/',
    note: 'Festivals, parades and shows across the city',
  },
  {
    name: 'East Passyunk Avenue',
    href: 'https://visiteastpassyunk.com/',
    note: 'Events along the avenue in South Philadelphia',
  },
  {
    name: 'Old City District',
    href: 'https://www.oldcitydistrict.org/first-friday',
    note: 'First Friday openings and programs',
  },
  {
    name: 'FDR Park',
    href: 'https://fdrparkphilly.org/',
    note: 'What’s happening at the park in South Philadelphia',
  },
]

export default function EventsPage() {
  const upcoming = getUpcomingEvents()

  return (
    <PageShell title="Events" intro="What’s coming up in South Philly and around the city.">
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          {upcoming.length > 0 ? (
            <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
              {upcoming.map((event) => (
                <EventCard key={event.id} event={event} />
              ))}
            </div>
          ) : (
            <p className="text-center text-lg text-text-light">
              We don’t have any events listed right now. Try the calendars below.
            </p>
          )}
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-8 font-serif text-3xl font-bold">More local calendars</h2>
          <ul className="grid grid-cols-1 gap-6 md:grid-cols-2">
            {calendars.map((calendar) => (
              <li key={calendar.name} className="border-t-2 border-primary-black pt-4">
                <a
                  href={calendar.href}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-serif text-xl font-bold transition-colors hover:text-primary-red"
                >
                  {calendar.name}
                </a>
                <p className="mt-1 text-text-light">{calendar.note}</p>
              </li>
            ))}
          </ul>
          <p className="mt-12 text-lg">
            Hosting something in the neighborhood?{' '}
            <a href={mailto('Event for the RowHome calendar')} className="font-medium text-red-700 underline">
              Email us the details
            </a>
            .
          </p>
        </div>
      </section>
    </PageShell>
  )
}
