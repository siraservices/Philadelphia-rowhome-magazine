import type { Metadata } from 'next'
import Image from 'next/image'
import { notFound } from 'next/navigation'
import PageShell from '@/components/PageShell'
import { events } from '@/lib/mockData'
import { formatEventDates } from '@/lib/utils'

interface EventPageProps {
  params: { id: string }
}

export function generateStaticParams() {
  return events.map((event) => ({ id: event.id }))
}

export function generateMetadata({ params }: EventPageProps): Metadata {
  const event = events.find((e) => e.id === params.id)
  return event ? { title: event.title, description: event.description } : { title: 'Event not found' }
}

export default function EventPage({ params }: EventPageProps) {
  const event = events.find((e) => e.id === params.id)

  if (!event) {
    notFound()
  }

  const facts = [
    { label: 'When', value: formatEventDates(event.date, event.endDate) },
    { label: 'Time', value: event.time },
    { label: 'Where', value: event.location },
  ]

  return (
    <PageShell title={event.title} intro={event.description} parent={{ name: 'Events', href: '/events' }}>
      <section className="py-12 md:py-16">
        <div className="container-magazine grid grid-cols-1 gap-10 lg:grid-cols-3">
          <div className="lg:col-span-2">
            {event.image && (
              <figure className="mb-8">
                <Image
                  src={event.image}
                  alt={event.imageAlt ?? ''}
                  width={1200}
                  height={900}
                  sizes="(min-width: 1024px) 66vw, 100vw"
                  className="h-64 w-full object-cover md:h-96"
                  priority
                />
                <figcaption className="mt-2 text-sm italic text-text-light">AI-generated image</figcaption>
              </figure>
            )}
            <div className="space-y-4 text-lg leading-relaxed">
              {event.details.map((paragraph) => (
                <p key={paragraph}>{paragraph}</p>
              ))}
            </div>
          </div>

          <aside className="self-start bg-background-light p-6">
            <dl className="space-y-4">
              {facts.map((fact) => (
                <div key={fact.label}>
                  <dt className="text-sm text-text-light">{fact.label}</dt>
                  <dd className="font-medium">{fact.value}</dd>
                </div>
              ))}
            </dl>
            <a
              href={event.url}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-primary mt-6 inline-block"
            >
              Official event page
            </a>
            <p className="mt-4 text-sm text-text-light">Plans can change. Check the official page before you go.</p>
          </aside>
        </div>
      </section>
    </PageShell>
  )
}
