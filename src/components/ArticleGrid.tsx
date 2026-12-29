import ArticleCard from '@/components/ArticleCard'
import { Article } from '@/types'

export default function ArticleGrid({ articles }: { articles: Article[] }) {
  return (
    <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
      {articles.map((article) => (
        <ArticleCard key={article.id} article={article} layout="grid" />
      ))}
    </div>
  )
}
