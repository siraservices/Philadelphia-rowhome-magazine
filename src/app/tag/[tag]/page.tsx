import type { Metadata } from 'next'
import { notFound } from 'next/navigation'
import ArticleGrid from '@/components/ArticleGrid'
import PageShell from '@/components/PageShell'
import { getAllTags, getArticlesByTag } from '@/lib/mockData'

interface TagPageProps {
  params: { tag: string }
}

export function generateStaticParams() {
  return getAllTags().map((tag) => ({ tag }))
}

export function generateMetadata({ params }: TagPageProps): Metadata {
  return { title: `Stories tagged #${params.tag}` }
}

export default function TagPage({ params }: TagPageProps) {
  const articles = getArticlesByTag(params.tag)

  if (articles.length === 0) {
    notFound()
  }

  return (
    <PageShell
      title={`#${params.tag}`}
      intro={`${articles.length} ${articles.length === 1 ? 'story' : 'stories'} with this tag.`}
      parent={{ name: 'All Stories', href: '/articles' }}
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <ArticleGrid articles={articles} />
        </div>
      </section>
    </PageShell>
  )
}
