// Renders the simple text format described in src/lib/stories.ts.
function withBold(text: string) {
  return text
    .split(/\*\*(.+?)\*\*/g)
    .map((part, index) => (index % 2 === 1 ? <strong key={index}>{part}</strong> : part))
}

export default function StoryBody({ content }: { content: string }) {
  const blocks = content.trim().split(/\n\s*\n/)

  return (
    <div className="prose prose-lg max-w-none">
      {blocks.map((block, index) => {
        if (block.startsWith('## ')) {
          return <h2 key={index}>{block.slice(3)}</h2>
        }

        const lines = block.split('\n')
        if (lines.every((line) => line.startsWith('- '))) {
          return (
            <ul key={index}>
              {lines.map((line) => (
                <li key={line}>{withBold(line.slice(2))}</li>
              ))}
            </ul>
          )
        }

        return (
          <p key={index} className={index === 0 ? 'lead' : undefined}>
            {withBold(block)}
          </p>
        )
      })}
    </div>
  )
}
