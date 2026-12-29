'use client'

import { useState, useEffect } from 'react'
import Link from 'next/link'
import Image from 'next/image'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/react/24/outline'
import { Article } from '@/types'
import Avatar from '@/components/Avatar'
import { format } from 'date-fns'

interface HeroSectionProps {
  articles: Article[]
}

export default function HeroSection({ articles }: HeroSectionProps) {
  const [currentSlide, setCurrentSlide] = useState(0)
  const [isAutoPlaying, setIsAutoPlaying] = useState(true)

  useEffect(() => {
    if (!isAutoPlaying) return

    const interval = setInterval(() => {
      setCurrentSlide((prev) => (prev + 1) % articles.length)
    }, 5000)

    return () => clearInterval(interval)
  }, [articles.length, isAutoPlaying])

  const goToSlide = (index: number) => {
    setCurrentSlide(index)
    setIsAutoPlaying(false)
    setTimeout(() => setIsAutoPlaying(true), 10000) // Resume auto-play after 10 seconds
  }

  const goToPrevious = () => {
    setCurrentSlide((prev) => (prev - 1 + articles.length) % articles.length)
    setIsAutoPlaying(false)
  }

  const goToNext = () => {
    setCurrentSlide((prev) => (prev + 1) % articles.length)
    setIsAutoPlaying(false)
  }

  if (!articles.length) return null

  const currentArticle = articles[currentSlide]

  return (
    <section className="relative flex min-h-[60vh] flex-col overflow-hidden md:min-h-[70vh]">
      {/* Background Image */}
      <div className="absolute inset-0">
        <Image
          src={currentArticle.featuredImage}
          alt={currentArticle.imageAlt}
          fill
          style={{ objectPosition: currentArticle.imagePosition }}
          className="object-cover transition-opacity duration-500"
          priority
        />
        <div className="absolute inset-0 bg-black bg-opacity-40" />
      </div>

      {/* Content Overlay */}
      <div className="container-magazine relative flex w-full flex-1 flex-col justify-end gap-6 pb-6 pt-12 lg:flex-row lg:items-end lg:justify-between lg:gap-12 lg:pb-10">
        {/* Slides share one grid cell, so the section keeps the height of the tallest one. */}
        <div className="grid max-w-3xl items-end text-white">
          {articles.map((article, index) => {
            const isCurrent = index === currentSlide
            const Heading = isCurrent ? 'h1' : 'div'

            return (
              <div
                key={article.id}
                className={`col-start-1 row-start-1 ${isCurrent ? '' : 'invisible'}`}
              >
                {/* Category Badge */}
                <Link
                  href={`/category/${article.category.slug}`}
                  className="inline-block bg-primary-red text-white px-4 py-2 text-sm font-medium uppercase tracking-wide mb-4 hover:bg-red-700 transition-colors"
                >
                  {article.category.name}
                </Link>

                {/* Title */}
                <Heading className="text-3xl md:text-5xl lg:text-6xl font-serif font-bold leading-tight mb-4">
                  <Link
                    href={`/articles/${article.slug}`}
                    className="hover:text-gray-200 transition-colors"
                  >
                    {article.title}
                  </Link>
                </Heading>

                {/* Excerpt */}
                <p className="text-lg md:text-xl text-gray-200 leading-relaxed mb-6 max-w-2xl">
                  {article.excerpt}
                </p>

                {/* Meta Information */}
                <div className="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-gray-300">
                  <div className="flex items-center space-x-2">
                    <Avatar name={article.author.name} src={article.author.avatar} size={32} />
                    <span>By {article.author.name}</span>
                  </div>
                  <time dateTime={article.publishedAt}>
                    {format(new Date(article.publishedAt), 'MMMM d, yyyy')}
                  </time>
                  <span>{article.readTime} min read</span>
                </div>
              </div>
            )
          })}
        </div>

        {/* Navigation Controls */}
        {articles.length > 1 && (
          <div className="flex flex-shrink-0 items-center justify-between gap-2">
            <button
              onClick={goToPrevious}
              className="bg-black bg-opacity-50 hover:bg-opacity-75 text-white p-2.5 transition-all duration-200"
              aria-label="Previous article"
            >
              <ChevronLeftIcon className="h-6 w-6" />
            </button>
            {/* Dots, where the thumbnails are hidden */}
            <div className="flex lg:hidden">
              {articles.map((article, index) => (
                <button
                  key={article.id}
                  onClick={() => goToSlide(index)}
                  className="p-2"
                  aria-label={`Go to slide ${index + 1}`}
                  aria-current={index === currentSlide}
                >
                  <span
                    className={`block h-3 w-3 rounded-full ${
                      index === currentSlide ? 'bg-white' : 'bg-white bg-opacity-50'
                    }`}
                  />
                </button>
              ))}
            </div>
            <button
              onClick={goToNext}
              className="bg-black bg-opacity-50 hover:bg-opacity-75 text-white p-2.5 transition-all duration-200"
              aria-label="Next article"
            >
              <ChevronRightIcon className="h-6 w-6" />
            </button>
          </div>
        )}
      </div>

      {/* Thumbnail Navigation (Desktop) */}
      {articles.length > 1 && (
        <div className="relative hidden bg-black lg:block bg-opacity-75">
          <div className="container-magazine py-4">
            <div className="flex space-x-4 overflow-x-auto">
              {articles.map((article, index) => (
                <button
                  key={article.id}
                  onClick={() => goToSlide(index)}
                  className={`flex-shrink-0 flex items-center space-x-3 p-3 rounded transition-all duration-200 ${
                    index === currentSlide
                      ? 'bg-white bg-opacity-20'
                      : 'hover:bg-white hover:bg-opacity-10'
                  }`}
                >
                  <Image
                    src={article.featuredImage}
                    alt={article.imageAlt}
                    width={60}
                    height={40}
                    className="object-cover rounded"
                  />
                  <div className="text-left text-white min-w-0">
                    <h4 className="text-sm font-medium truncate max-w-xs">
                      {article.title}
                    </h4>
                    <p className="text-xs text-gray-300">
                      {article.category.name}
                    </p>
                  </div>
                </button>
              ))}
            </div>
          </div>
        </div>
      )}
    </section>
  )
}
