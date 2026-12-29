import Image from 'next/image'
import Link from 'next/link'
import { CalendarIcon, MapPinIcon } from '@heroicons/react/24/outline'
import { Event } from '@/types'
import { formatEventDates } from '@/lib/utils'

export default function EventCard({ event }: { event: Event }) {
  return (
    <article className="flex flex-col border border-gray-200 bg-white transition-shadow hover:shadow-lg">
      {event.image && (
        <div className="relative h-48 overflow-hidden">
          <Image
            src={event.image}
            alt={event.imageAlt ?? ''}
            fill
            sizes="(min-width: 768px) 33vw, 100vw"
            className="object-cover"
          />
        </div>
      )}
      <div className="flex flex-1 flex-col p-6">
        <div className="mb-3 space-y-1 text-sm text-text-light">
          <p className="flex items-center gap-2">
            <CalendarIcon className="h-4 w-4 flex-shrink-0" />
            {formatEventDates(event.date, event.endDate)}
          </p>
          <p className="flex items-center gap-2">
            <MapPinIcon className="h-4 w-4 flex-shrink-0" />
            {event.location}
          </p>
        </div>
        <h3 className="mb-3 font-serif text-xl font-bold transition-colors hover:text-primary-red">
          <Link href={`/events/${event.id}`}>{event.title}</Link>
        </h3>
        <p className="mb-4 text-text-light">{event.description}</p>
        <div className="mt-auto flex items-center justify-between text-sm font-medium text-primary-red">
          <span>{event.category}</span>
          <Link href={`/events/${event.id}`} className="transition-colors hover:text-red-700">
            Event details →
          </Link>
        </div>
      </div>
    </article>
  )
}
