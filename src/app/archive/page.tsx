import type { Metadata } from 'next'
import IssueList from '@/components/IssueList'
import PageShell from '@/components/PageShell'
import { contact, issues, issuuProfile } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Back Issues',
  description: 'Read back issues of Philadelphia RowHome Magazine online.',
}

export default function ArchivePage() {
  const years = Array.from(new Set(issues.map((issue) => issue.name.split(' ')[1])))

  return (
    <PageShell
      title="Back Issues"
      intro="Every issue since 2020, free to read online."
      parent={{ name: 'In the Magazine', href: '/magazine' }}
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine space-y-14">
          {years.map((year) => (
            <div key={year}>
              <h2 className="mb-6 font-serif text-3xl font-bold">{year}</h2>
              <IssueList issues={issues.filter((issue) => issue.name.endsWith(year))} />
            </div>
          ))}
          <p className="border-t border-gray-200 pt-8 text-lg">
            Looking for something older?{' '}
            <a href={issuuProfile} target="_blank" rel="noopener noreferrer" className="text-red-700 underline">
              Our Issuu page
            </a>{' '}
            goes back to 2012. To ask about printed copies, call{' '}
            <a href={contact.phoneHref} className="text-red-700 underline">
              {contact.phone}
            </a>
            .
          </p>
        </div>
      </section>
    </PageShell>
  )
}
