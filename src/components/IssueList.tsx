import { format, parseISO } from 'date-fns'
import { Issue, issueUrl } from '@/lib/magazine'

export default function IssueList({ issues }: { issues: Issue[] }) {
  return (
    <ul className="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2 lg:grid-cols-4">
      {issues.map((issue) => (
        <li key={issue.issuuId} className="border-t-2 border-primary-black pt-4">
          <a
            href={issueUrl(issue)}
            target="_blank"
            rel="noopener noreferrer"
            className="font-serif text-xl font-bold transition-colors hover:text-primary-red"
          >
            {issue.name}
          </a>
          {issue.theme && <p className="mt-1">{issue.theme}</p>}
          <p className="mt-1 text-sm text-text-light">
            Online {format(parseISO(issue.published), 'MMMM d, yyyy')}
          </p>
        </li>
      ))}
    </ul>
  )
}
