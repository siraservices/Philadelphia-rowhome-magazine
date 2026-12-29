import type { Metadata } from 'next'
import Link from 'next/link'
import IssueList from '@/components/IssueList'
import IssueReader from '@/components/IssueReader'
import PageShell from '@/components/PageShell'
import { currentIssue, issues } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'In the Magazine',
  description: 'The current issue and recent issues of Philadelphia RowHome Magazine.',
}

export default function MagazinePage() {
  return (
    <PageShell
      title="In the Magazine"
      intro="Philadelphia RowHome Magazine comes out four times a year. Read the latest issue here."
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine max-w-6xl">
          <h2 className="font-serif text-3xl font-bold">{currentIssue.name}</h2>
          {currentIssue.theme && <p className="mb-8 mt-2 text-lg text-text-light">{currentIssue.theme}</p>}
          <IssueReader issue={currentIssue} />
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine">
          <div className="mb-8 flex flex-wrap items-baseline justify-between gap-4">
            <h2 className="font-serif text-3xl font-bold">Recent issues</h2>
            <Link href="/archive" className="font-medium text-red-700 transition-colors hover:text-primary-red">
              All back issues →
            </Link>
          </div>
          <IssueList issues={issues.slice(1, 5)} />
        </div>
      </section>
    </PageShell>
  )
}
