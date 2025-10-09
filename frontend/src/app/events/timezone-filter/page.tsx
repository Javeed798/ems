'use client'

import { useEffect, useState } from 'react'
import { Calendar, Clock, MapPin, Users, Filter } from 'lucide-react'
import { api, EventDto } from '../../../lib/api'
import { Button } from '../../../components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '../../../components/ui/card'
import { Badge } from '../../../components/ui/badge'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '../../../components/ui/select'
import { Header } from '../../../components/layout/Header'
import Link from 'next/link'

function formatDateWithTimezone(dateString: string, timezone: string) {
  const date = new Date(dateString)
  return date.toLocaleString('en-US', {
    timeZone: timezone,
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  })
}

export default function TimezoneFilterPage() {
  const [allEvents, setAllEvents] = useState<EventDto[]>([])
  const [availableTimezones, setAvailableTimezones] = useState<{value: string, label: string}[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [selectedTimezone, setSelectedTimezone] = useState('Asia/Kolkata')
  const [page, setPage] = useState(1)
  const [hasMore, setHasMore] = useState(false)

  const timezoneLabels: Record<string, string> = {
    'UTC': 'UTC (Coordinated Universal Time)',
    'Asia/Kolkata': 'Asia/Kolkata (Indian Standard Time)',
    'America/New_York': 'America/New_York (Eastern Time)',
    'America/Los_Angeles': 'America/Los_Angeles (Pacific Time)',
    'Europe/London': 'Europe/London (Greenwich Mean Time)',
    'Europe/Paris': 'Europe/Paris (Central European Time)',
    'Asia/Tokyo': 'Asia/Tokyo (Japan Standard Time)',
    'Asia/Shanghai': 'Asia/Shanghai (China Standard Time)',
    'Australia/Sydney': 'Australia/Sydney (Australian Eastern Time)',
    'Asia/Dubai': 'Asia/Dubai (Gulf Standard Time)',
  }

  async function loadEvents(p = 1) {
    setLoading(true)
    setError(null)
    try {
      // Load all events without timezone filter to get all events
      const res = await api.listEvents({ 
        per_page: 50, 
        page: p
      })
      setAllEvents(res.data.data)
      setHasMore(res.data.pagination.has_more_pages)
      
      // Extract unique timezones from events
      const uniqueTimezones = [...new Set(res.data.data.map(event => event.timezone))]
      const availableTz = uniqueTimezones.map(tz => ({
        value: tz,
        label: timezoneLabels[tz] || `${tz} (${tz})`
      }))
      
      // Add common viewing timezones
      const commonTimezones = [
        { value: 'UTC', label: timezoneLabels['UTC'] },
        { value: 'Asia/Kolkata', label: timezoneLabels['Asia/Kolkata'] },
        { value: 'America/New_York', label: timezoneLabels['America/New_York'] },
        { value: 'Europe/London', label: timezoneLabels['Europe/London'] },
        { value: 'Asia/Tokyo', label: timezoneLabels['Asia/Tokyo'] },
      ]
      
      // Combine and deduplicate
      const allTimezones = [...commonTimezones, ...availableTz.filter(tz => 
        !commonTimezones.some(common => common.value === tz.value)
      )]
      
      setAvailableTimezones(allTimezones)
    } catch (e: any) {
      setError(e.message || 'Failed to load events')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    loadEvents(page)
  }, [page])

  const handleTimezoneChange = (timezone: string) => {
    setSelectedTimezone(timezone)
  }

  return (
    <>
      <Header />
      <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          {/* Page Header */}
          <div className="mb-8">
            <div className="flex items-center gap-3 mb-4">
              <Filter className="h-8 w-8 text-blue-600" />
              <h1 className="text-3xl font-bold text-gray-900">Events by Timezone</h1>
            </div>
            <p className="text-gray-600 mb-6">
              View events in different timezones. All times are converted and displayed in your selected timezone.
            </p>
            
            {/* Timezone Filter */}
            <Card className="bg-white shadow-md">
              <CardHeader>
                <CardTitle className="flex items-center gap-2">
                  <Clock className="h-5 w-5" />
                  Select Timezone
                </CardTitle>
              </CardHeader>
              <CardContent>
                <div className="flex items-center gap-4">
                  <Select value={selectedTimezone} onValueChange={handleTimezoneChange}>
                    <SelectTrigger className="w-[400px]">
                      <SelectValue placeholder="Choose timezone..." />
                    </SelectTrigger>
                    <SelectContent>
                      {availableTimezones.map((tz) => (
                        <SelectItem key={tz.value} value={tz.value}>
                          {tz.label}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                  <Badge variant="secondary" className="bg-blue-100 text-blue-800">
                    Current: {selectedTimezone}
                  </Badge>
                </div>
              </CardContent>
            </Card>
          </div>

          {/* Loading & Error States */}
          {loading && (
            <div className="text-center py-12">
              <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
              <p className="text-gray-500">Loading events...</p>
            </div>
          )}
          
          {error && (
            <Card className="bg-red-50 border-red-200">
              <CardContent className="p-6">
                <p className="text-red-600">{error}</p>
              </CardContent>
            </Card>
          )}

          {/* Events Grid */}
          {!loading && !error && (
            <>
              {allEvents.length === 0 ? (
                <Card className="text-center py-12">
                  <CardContent>
                    <Calendar className="h-16 w-16 text-gray-400 mx-auto mb-4" />
                    <h3 className="text-lg font-medium text-gray-900 mb-2">No Events Found</h3>
                    <p className="text-gray-500 mb-4">
                      No upcoming events available
                    </p>
                    <Button asChild>
                      <Link href="/events">Create Your First Event</Link>
                    </Button>
                  </CardContent>
                </Card>
              ) : (
                <>
                  <div className="mb-6 space-y-3">
                    <p className="text-sm text-gray-600">
                      Showing {allEvents.length} events converted to <strong>{selectedTimezone}</strong>
                    </p>
                    {allEvents.length > 0 && (
                      <div className="flex flex-wrap gap-2">
                        <span className="text-xs text-gray-500">Original event timezones:</span>
                        {[...new Set(allEvents.map(e => e.timezone))].map(tz => (
                          <Badge key={tz} variant="outline" className="text-xs">
                            {tz}
                          </Badge>
                        ))}
                      </div>
                    )}
                  </div>
                  <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    {allEvents.map((event) => (
                      <Card key={event.id} className="bg-white shadow-md hover:shadow-lg transition-all duration-200 border-l-4 border-l-blue-500">
                        <CardHeader className="pb-3">
                          <CardTitle className="line-clamp-2 text-lg">{event.name}</CardTitle>
                          <div className="flex items-center text-sm text-gray-600">
                            <MapPin className="h-4 w-4 mr-1" />
                            {event.location}
                          </div>
                        </CardHeader>
                        <CardContent className="space-y-4">
                          {/* Event Times in Selected Timezone */}
                          <div className="space-y-2">
                            <div className="flex items-center text-sm">
                              <Clock className="h-4 w-4 mr-2 text-green-600" />
                              <div>
                                <p className="font-medium">Start: {formatDateWithTimezone(event.start_time, selectedTimezone)}</p>
                                <p className="text-gray-600">End: {formatDateWithTimezone(event.end_time, selectedTimezone)}</p>
                              </div>
                            </div>
                          </div>

                          {/* Capacity Info */}
                          <div className="flex items-center justify-between">
                            <div className="flex items-center text-sm">
                              <Users className="h-4 w-4 mr-1 text-blue-600" />
                              <span>{event.current_registrations}/{event.max_capacity}</span>
                            </div>
                            <Badge 
                              variant={event.available_capacity > 0 ? 'secondary' : 'destructive'}
                              className={event.available_capacity > 0 ? 'bg-green-100 text-green-800' : ''}
                            >
                              {event.available_capacity > 0 
                                ? `${event.available_capacity} spots left` 
                                : 'Full'
                              }
                            </Badge>
                          </div>

                          {/* Original Timezone Info */}
                          <div className="text-xs text-gray-500 bg-gray-50 p-2 rounded">
                            <p>Original timezone: {event.timezone}</p>
                            <p>Original time: {new Date(event.start_time).toLocaleString()}</p>
                          </div>

                          {/* Description */}
                          {event.description && (
                            <p className="text-sm text-gray-600 line-clamp-2">{event.description}</p>
                          )}

                          {/* Actions */}
                          <div className="flex gap-2 pt-2">
                            <Button asChild variant="outline" size="sm" className="flex-1">
                              <Link href={`/events/${event.id}?tz=${selectedTimezone}`}>
                                View Details
                              </Link>
                            </Button>
                            <Button asChild size="sm" className="flex-1">
                              <Link href={`/events/${event.id}/invite`}>
                                Register
                              </Link>
                            </Button>
                          </div>
                        </CardContent>
                      </Card>
                    ))}
                  </div>

                  {/* Pagination */}
                  <div className="flex items-center justify-center gap-4">
                    <Button
                      variant="outline"
                      onClick={() => setPage((p) => Math.max(1, p - 1))}
                      disabled={page === 1}
                    >
                      Previous
                    </Button>
                    <span className="text-sm text-gray-600 bg-white px-3 py-1 rounded border">
                      Page {page}
                    </span>
                    <Button
                      variant="outline"
                      onClick={() => setPage((p) => p + 1)}
                      disabled={!hasMore}
                    >
                      Next
                    </Button>
                  </div>
                </>
              )}
            </>
          )}
        </div>
      </div>
    </>
  )
}
