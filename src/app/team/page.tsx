import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import { contributors, staff } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Our Team',
  description: 'The people who make Philadelphia RowHome Magazine.',
}

export default function TeamPage() {
  return (
    <PageShell
      title="Our Team"
      intro="The people behind the magazine, as listed in the Fall 2026 issue."
      parent={{ name: 'About Us', href: '/about' }}
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <dl className="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            {staff.map((entry) => (
              <div key={entry.role} className="border-t-2 border-primary-black pt-4">
                <dt className="text-sm text-text-light">{entry.role}</dt>
                {entry.names.map((name) => (
                  <dd key={name} className="mt-1 font-serif text-xl font-bold">
                    {name}
                  </dd>
                ))}
              </div>
            ))}
          </dl>
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-8 font-serif text-3xl font-bold">Contributors</h2>
          <ul className="columns-1 gap-8 sm:columns-2 lg:columns-4">
            {contributors.map((name) => (
              <li key={name} className="mb-2">
                {name}
              </li>
            ))}
          </ul>
        </div>
      </section>
    </PageShell>
  )
}
