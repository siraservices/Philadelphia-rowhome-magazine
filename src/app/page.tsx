import Header from '@/components/Header'
import Footer from '@/components/Footer'
import HeroSection from '@/components/HeroSection'
import ArticleCard from '@/components/ArticleCard'
import AdSlot from '@/components/AdSlot'
import EventCard from '@/components/EventCard'
import { getFeaturedArticles, getLatestArticles, getUpcomingEvents } from '@/lib/mockData'
import Link from 'next/link'
import Image from 'next/image'

// Rebuild hourly so finished events drop off.
export const revalidate = 3600

export default function HomePage() {
  const featuredArticles = getFeaturedArticles()
  const latestArticles = getLatestArticles(6)
  const upcomingEvents = getUpcomingEvents().slice(0, 3)

  return (
    <div className="min-h-screen bg-white">
      <Header />
      
      {/* Hero Section */}
      <HeroSection articles={featuredArticles} />

      {/* Advertisement: Sidebar (Desktop) / Banner (Mobile) */}
      <div className="container-magazine py-8">
        <div className="flex justify-end">
          {/* Desktop Sidebar Ad */}
          <div className="hidden lg:block">
            <AdSlot 
              position="sidebar-top" 
              size="300x250" 
              style="banner"
            />
          </div>
          {/* Mobile Banner Ad */}
          <div className="lg:hidden w-full">
            <AdSlot 
              position="mobile-banner-top" 
              size="320x50" 
              style="banner"
            />
          </div>
        </div>
      </div>

      <main>
        {/* Latest Articles Section */}
        <section className="py-16 bg-white">
          <div className="container-magazine">
            <div className="flex items-center justify-between mb-12">
              <h2 className="text-3xl md:text-4xl font-serif font-bold">
                Latest Stories
              </h2>
              <Link
                href="/articles"
                className="text-primary-red hover:text-red-700 font-medium transition-colors"
              >
                View All Articles →
              </Link>
            </div>

            {/* Article Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
              {latestArticles.map((article) => (
                <ArticleCard
                  key={article.id}
                  article={article}
                  layout="grid"
                  showExcerpt={true}
                  showAuthor={true}
                  showDate={true}
                  showCategory={true}
                />
              ))}
            </div>
          </div>
        </section>

        {/* Advertisement: In-stream after Latest Stories */}
        <div className="container-magazine py-8">
          <AdSlot 
            position="in-stream-1" 
            size="responsive" 
            style="native"
            className="w-full"
          />
        </div>

        {/* Featured Categories Section */}
        <section className="py-16 bg-background-light">
          <div className="container-magazine">
            <h2 className="text-3xl md:text-4xl font-serif font-bold text-center mb-12">
              Explore Philadelphia
            </h2>
            
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
              {/* Food & Dining */}
              <Link
                href="/menu"
                className="group relative h-64 overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
              >
                <Image
                  src="/images/sections/market.jpg"
                  alt="Produce under striped awnings at a sidewalk market"
                  fill
                  sizes="(min-width: 1024px) 25vw, (min-width: 768px) 50vw, 100vw"
                  className="object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all" />
                <div className="absolute bottom-0 left-0 right-0 p-6 text-white">
                  <h3 className="text-xl font-serif font-bold mb-2">Food & Dining</h3>
                  <p className="text-sm text-gray-200">Discover the flavors that make Philadelphia unique</p>
                </div>
              </Link>

              {/* Real Estate */}
              <Link
                href="/real-estate"
                className="group relative h-64 overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
              >
                <Image
                  src="/images/sections/rowhomes-morning.jpg"
                  alt="Brick rowhomes with painted doors and marble steps"
                  fill
                  sizes="(min-width: 1024px) 25vw, (min-width: 768px) 50vw, 100vw"
                  className="object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all" />
                <div className="absolute bottom-0 left-0 right-0 p-6 text-white">
                  <h3 className="text-xl font-serif font-bold mb-2">Real Estate</h3>
                  <p className="text-sm text-gray-200">Navigate the city's evolving neighborhoods</p>
                </div>
              </Link>

              {/* Arts & Culture */}
              <Link
                href="/arts"
                className="group relative h-64 overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
              >
                <Image
                  src="/images/sections/mosaic.jpg"
                  alt="Hands setting tile and mirror into a mosaic wall"
                  fill
                  sizes="(min-width: 1024px) 25vw, (min-width: 768px) 50vw, 100vw"
                  className="object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all" />
                <div className="absolute bottom-0 left-0 right-0 p-6 text-white">
                  <h3 className="text-xl font-serif font-bold mb-2">Arts & Culture</h3>
                  <p className="text-sm text-gray-200">Experience the creative spirit of the city</p>
                </div>
              </Link>

              {/* Lifestyle */}
              <Link
                href="/life"
                className="group relative h-64 overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
              >
                <Image
                  src="/images/sections/stoop-neighbors.jpg"
                  alt="Neighbors talking on a rowhome stoop"
                  fill
                  sizes="(min-width: 1024px) 25vw, (min-width: 768px) 50vw, 100vw"
                  className="object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all" />
                <div className="absolute bottom-0 left-0 right-0 p-6 text-white">
                  <h3 className="text-xl font-serif font-bold mb-2">Life</h3>
                  <p className="text-sm text-gray-200">Live well in the City of Brotherly Love</p>
                </div>
              </Link>
            </div>
          </div>
        </section>

        {/* Advertisement: Mid-page Banner */}
        <div className="container-magazine py-8">
          <div className="hidden md:block">
            <AdSlot 
              position="mid-page-banner" 
              size="728x90" 
              style="banner"
            />
          </div>
          <div className="md:hidden">
            <AdSlot 
              position="mid-page-banner-mobile" 
              size="320x50" 
              style="banner"
            />
          </div>
        </div>

        {/* Upcoming Events Section */}
        {upcomingEvents.length > 0 && (
          <section className="py-16 bg-white">
            <div className="container-magazine">
              <div className="flex items-center justify-between mb-12">
                <h2 className="text-3xl md:text-4xl font-serif font-bold">
                  Upcoming Events
                </h2>
                <Link
                  href="/events"
                  className="text-primary-red hover:text-red-700 font-medium transition-colors"
                >
                  View All Events →
                </Link>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                {upcomingEvents.map((event) => (
                  <EventCard key={event.id} event={event} />
                ))}
              </div>
            </div>
          </section>
        )}

        {/* Advertisement: In-stream after Events */}
        <div className="container-magazine py-8">
          <AdSlot 
            position="in-stream-2" 
            size="responsive" 
            style="native"
            className="w-full"
          />
        </div>

        {/* Newsletter Section */}
        <section className="py-16 bg-background-teal text-white">
          <div className="container-magazine text-center">
            <h2 className="text-3xl md:text-4xl font-serif font-bold mb-4">
              Stay in the Loop
            </h2>
            <p className="text-lg mb-8 max-w-2xl mx-auto">
              Get the latest Philadelphia stories, event updates, and neighborhood insights 
              delivered straight to your inbox.
            </p>
            <form className="max-w-md mx-auto flex flex-col sm:flex-row gap-4">
              <input
                type="email"
                placeholder="Enter your email address"
                className="flex-1 px-4 py-3 text-black focus:outline-none focus:ring-2 focus:ring-white"
                required
              />
              <button
                type="submit"
                className="bg-primary-red hover:bg-red-700 text-white px-8 py-3 font-medium transition-colors"
              >
                Subscribe
              </button>
            </form>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  )
}
