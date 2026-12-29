import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import { mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Local Directory',
  description: 'City services, transit, parks and shopping districts in South Philadelphia, with links and phone numbers.',
}

interface Listing {
  name: string
  note: string
  href: string
  phone?: string
}

// Public services and districts only. Checked December 29, 2026.
const groups: { title: string; listings: Listing[] }[] = [
  {
    title: 'City services',
    listings: [
      {
        name: 'Philly311',
        note: 'Non-emergency city services and information. Dial 311 inside the city.',
        href: 'https://www.phila.gov/departments/philly311/',
        phone: '215-686-8686',
      },
      {
        name: 'Block party permits',
        note: 'Apply to close your street for a party.',
        href: 'https://www.phila.gov/services/streets-sidewalks-alleys/street-closures/plan-a-block-party',
        phone: '215-686-5500',
      },
      {
        name: 'Free Library of Philadelphia',
        note: 'Branches, events and the online catalog.',
        href: 'https://www.freelibrary.org/',
      },
    ],
  },
  {
    title: 'Getting around',
    listings: [
      {
        name: 'SEPTA',
        note: 'Buses, trolleys, subway and Regional Rail.',
        href: 'https://www.septa.org/',
        phone: '215-580-7800',
      },
    ],
  },
  {
    title: 'Shopping districts',
    listings: [
      {
        name: 'South 9th Street Italian Market',
        note: 'Merchant directory and visitor information.',
        href: 'https://italianmarketphilly.org/',
      },
      {
        name: 'East Passyunk Avenue',
        note: 'Shops, restaurants and services along the avenue.',
        href: 'https://visiteastpassyunk.com/',
      },
    ],
  },
  {
    title: 'Parks and arts',
    listings: [
      {
        name: 'FDR Park',
        note: '1500 Pattison Avenue. Programs and visitor information.',
        href: 'https://fdrparkphilly.org/',
      },
      {
        name: 'Mural Arts Philadelphia',
        note: 'Public art projects and mural tours.',
        href: 'https://muralarts.org/',
        phone: '215-685-0750',
      },
    ],
  },
]

export default function DirectoryPage() {
  return (
    <PageShell title="Local Directory" intro="Useful numbers and links for life in South Philadelphia.">
      <section className="py-12 md:py-16">
        <div className="container-magazine space-y-14">
          {groups.map((group) => (
            <div key={group.title}>
              <h2 className="mb-6 font-serif text-3xl font-bold">{group.title}</h2>
              <ul className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                {group.listings.map((listing) => (
                  <li key={listing.name} className="border-t-2 border-primary-black pt-4">
                    <a
                      href={listing.href}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="font-serif text-xl font-bold transition-colors hover:text-primary-red"
                    >
                      {listing.name}
                    </a>
                    <p className="mt-1 text-text-light">{listing.note}</p>
                    {listing.phone && (
                      <a
                        href={`tel:+1${listing.phone.replace(/-/g, '')}`}
                        className="mt-2 inline-block text-red-700 underline"
                      >
                        {listing.phone}
                      </a>
                    )}
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
      </section>

      <section className="bg-background-light py-12">
        <div className="container-magazine text-center">
          <h2 className="mb-3 font-serif text-2xl font-bold">Own a local business?</h2>
          <p className="mb-6 text-lg text-text-light">Ask us about being listed or advertising with RowHome.</p>
          <a href={mailto('Business listing')} className="btn-primary inline-block">
            Email us
          </a>
        </div>
      </section>
    </PageShell>
  )
}
