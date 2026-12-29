import type { Metadata } from 'next'
import ArticleGrid from '@/components/ArticleGrid'
import PageShell from '@/components/PageShell'
import { getLatestArticles } from '@/lib/mockData'

export const metadata: Metadata = {
  title: 'All Stories',
  description: 'Every story from Philadelphia RowHome Magazine, newest first.',
}

export default function ArticlesPage() {
  return (
    <PageShell title="All Stories" intro="Food, homes, art, work and life in Philadelphia, newest first.">
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <ArticleGrid articles={getLatestArticles(Infinity)} />
        </div>
      </section>
    </PageShell>
  )
}
