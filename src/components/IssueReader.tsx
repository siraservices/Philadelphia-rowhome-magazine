import { Issue, issueEmbedUrl, issueUrl } from '@/lib/magazine'

// Issuu's page-turning reader for one printed issue.
export default function IssueReader({ issue }: { issue: Issue }) {
  return (
    <div>
      <iframe
        src={issueEmbedUrl(issue)}
        title={`Philadelphia RowHome Magazine, ${issue.name}`}
        className="h-[480px] w-full border-0 bg-gray-800 md:h-[720px]"
        loading="lazy"
        allowFullScreen
      />
      <p className="mt-3 text-sm text-text-light">
        Trouble with the reader?{' '}
        <a href={issueUrl(issue)} target="_blank" rel="noopener noreferrer" className="text-red-700 underline">
          Open {issue.name} on Issuu
        </a>
        .
      </p>
    </div>
  )
}
