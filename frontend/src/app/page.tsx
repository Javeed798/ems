'use client'

import { useEffect, useState } from 'react'
import Link from 'next/link'
import { Calendar, Users, Plus, TrendingUp, Clock } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '../components/ui/card'
import { Header } from '../components/layout/Header'
import { EventFormModal, EventFormData } from '../components/events/EventFormModal'
import { api } from '../lib/api'

export default function Home() {
  const [createOpen, setCreateOpen] = useState(false)
  const [creating, setCreating] = useState(false)
  const [stats, setStats] = useState({ totalEvents: 0, totalAttendees: 0, upcomingEvents: 0 })
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadStats()
  }, [])

  async function loadStats() {
    setLoading(true)
    try {
      const res = await api.listEvents({ per_page: 100, page: 1 })
      const events = res.data.data
      const totalEvents = res.data.pagination.total
      const totalAttendees = events.reduce((sum, e) => sum + e.current_registrations, 0)
      const upcomingEvents = events.length
      setStats({ totalEvents, totalAttendees, upcomingEvents })
    } catch {
      setStats({ totalEvents: 0, totalAttendees: 0, upcomingEvents: 0 })
    } finally {
      setLoading(false)
    }
  }

  async function handleCreateEvent(data: EventFormData) {
    setCreating(true)
    try {
      // Format datetime-local to match backend format: "2026-06-15T09:00:00+05:30"
      // The datetime-local gives us "2026-06-15T09:00", we need to add seconds
      const startTime = data.start_time_local.length === 16 
        ? `${data.start_time_local}:00` 
        : data.start_time_local
      const endTime = data.end_time_local.length === 16 
        ? `${data.end_time_local}:00` 
        : data.end_time_local
      
      await api.createEvent({
        name: data.name,
        location: data.location,
        start_time: startTime,
        end_time: endTime,
        max_capacity: data.max_capacity,
        timezone: data.timezone,
        description: data.description || undefined,
      })
      setCreateOpen(false)
      await loadStats()
    } catch (e: any) {
      alert(e.message || 'Failed to create event')
    } finally {
      setCreating(false)
    }
  }

  return (
    <>
      <Header />
      <div className="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
        <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
          {/* Hero Section */}
          <div className="text-center mb-12">
            <h2 className="text-5xl font-bold text-gray-900 mb-4">
              Welcome to Event Management
            </h2>
            <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
              Create, manage, and track your events seamlessly. Streamline attendee registration and boost engagement.
            </p>
            <div className="flex justify-center gap-4">
              <Button size="lg" className="bg-blue-600 hover:bg-blue-700" onClick={() => setCreateOpen(true)}>
                <Plus className="mr-2 h-5 w-5" />
                Create Event
              </Button>
              <Button asChild size="lg" variant="outline">
                <Link href="/events">
                  <Calendar className="mr-2 h-5 w-5" />
                  Browse Events
                </Link>
              </Button>
            </div>
          </div>

          {/* Stats Cards */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <Card className="bg-white shadow-lg hover:shadow-xl transition-shadow border-t-4 border-t-blue-500">
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium text-gray-600">Total Events</CardTitle>
                <Calendar className="h-5 w-5 text-blue-500" />
              </CardHeader>
              <CardContent>
                <div className="text-3xl font-bold text-gray-900">
                  {loading ? '...' : stats.totalEvents}
                </div>
                <p className="text-xs text-gray-500 mt-1 flex items-center">
                  <TrendingUp className="h-3 w-3 mr-1 text-green-500" />
                  All time
                </p>
              </CardContent>
            </Card>

            <Card className="bg-white shadow-lg hover:shadow-xl transition-shadow border-t-4 border-t-green-500">
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium text-gray-600">Total Attendees</CardTitle>
                <Users className="h-5 w-5 text-green-500" />
              </CardHeader>
              <CardContent>
                <div className="text-3xl font-bold text-gray-900">
                  {loading ? '...' : stats.totalAttendees}
                </div>
                <p className="text-xs text-gray-500 mt-1 flex items-center">
                  <TrendingUp className="h-3 w-3 mr-1 text-green-500" />
                  Registered users
                </p>
              </CardContent>
            </Card>

            <Card className="bg-white shadow-lg hover:shadow-xl transition-shadow border-t-4 border-t-purple-500">
              <CardHeader className="flex flex-row items-center justify-between pb-2">
                <CardTitle className="text-sm font-medium text-gray-600">Upcoming Events</CardTitle>
                <Clock className="h-5 w-5 text-purple-500" />
              </CardHeader>
              <CardContent>
                <div className="text-3xl font-bold text-gray-900">
                  {loading ? '...' : stats.upcomingEvents}
                </div>
                <p className="text-xs text-gray-500 mt-1 flex items-center">
                  <TrendingUp className="h-3 w-3 mr-1 text-green-500" />
                  Active now
                </p>
              </CardContent>
            </Card>
          </div>

          {/* Features Grid */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <Card className="bg-white shadow-md hover:shadow-lg transition-shadow">
              <CardHeader>
                <CardTitle className="flex items-center text-lg">
                  <Calendar className="mr-3 h-6 w-6 text-blue-600" />
                  Event Management
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-gray-600 text-sm mb-4">
                  Create and manage events with ease. Set capacity, timezones, and track registrations in real-time.
                </p>
                <Button asChild variant="outline" className="w-full">
                  <Link href="/events">Manage Events</Link>
                </Button>
              </CardContent>
            </Card>

            <Card className="bg-white shadow-md hover:shadow-lg transition-shadow">
              <CardHeader>
                <CardTitle className="flex items-center text-lg">
                  <Users className="mr-3 h-6 w-6 text-green-600" />
                  Attendee Tracking
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-gray-600 text-sm mb-4">
                  Register attendees, confirm participation, and manage event capacity efficiently.
                </p>
                <Button asChild variant="outline" className="w-full">
                  <Link href="/events">View Attendees</Link>
                </Button>
              </CardContent>
            </Card>

            <Card className="bg-white shadow-md hover:shadow-lg transition-shadow">
              <CardHeader>
                <CardTitle className="flex items-center text-lg">
                  <Clock className="mr-3 h-6 w-6 text-purple-600" />
                  Timezone Support
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-gray-600 text-sm mb-4">
                  Full timezone management for global events. Display times in any timezone automatically.
                </p>
                <Button asChild variant="outline" className="w-full">
                  <Link href="/events">Explore Features</Link>
                </Button>
              </CardContent>
            </Card>
          </div>
        </main>

        {/* Footer */}
        <footer className="bg-white border-t mt-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="text-center text-gray-600">
              <p>&copy; 2024 Event Management System. Built with Next.js & Laravel.</p>
            </div>
          </div>
        </footer>
      </div>

      <EventFormModal
        open={createOpen}
        onOpenChange={setCreateOpen}
        onSubmit={handleCreateEvent}
        mode="create"
        submitting={creating}
      />
    </>
  )
}