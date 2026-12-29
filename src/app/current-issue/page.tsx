import type { Metadata } from 'next'
import Link from 'next/link'
import IssueReader from '@/components/IssueReader'
import PageShell from '@/components/PageShell'
import { contact, currentIssue } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Current Issue',
  description: 'Read the current issue of Philadelphia RowHome Magazine online.',
}

export default function CurrentIssuePage() {
  return (
    <PageShell
      title={currentIssue.name}
      intro={currentIssue.theme}
      parent={{ name: 'In the Magazine', href: '/magazine' }}
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine max-w-6xl">
          <IssueReader issue={currentIssue} />
          <div className="mt-10 flex flex-col gap-4 sm:flex-row sm:items-center">
            <Link href="/archive" className="btn-secondary text-center">
              Browse back issues
            </Link>
            <p>
              Want it in print? Call{' '}
              <a href={contact.phoneHref} className="font-medium text-red-700 underline">
                {contact.phone}
              </a>
              .
            </p>
          </div>
        </div>
      </section>
    </PageShell>
  )
}
