'use client'

import { useState } from 'react'
import { Clock, Globe } from 'lucide-react'
import { Card, CardContent, CardHeader, CardTitle } from '../ui/card'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '../ui/select'

interface TimezoneDemoProps {
  eventStartTime: string
  eventEndTime: string
  originalTimezone: string
}

export function TimezoneDemo({ eventStartTime, eventEndTime, originalTimezone }: TimezoneDemoProps) {
  const [selectedTimezone, setSelectedTimezone] = useState('Asia/Kolkata')

  const timezones = [
    { value: 'UTC', label: 'UTC' },
    { value: 'Asia/Kolkata', label: 'Asia/Kolkata (IST)' },
    { value: 'America/New_York', label: 'America/New_York (EST)' },
    { value: 'Europe/London', label: 'Europe/London (GMT)' },
    { value: 'Asia/Tokyo', label: 'Asia/Tokyo (JST)' },
    { value: 'Australia/Sydney', label: 'Australia/Sydney (AEDT)' },
  ]

  function formatTimeInTimezone(dateString: string, timezone: string) {
    return new Date(dateString).toLocaleString('en-US', {
      timeZone: timezone,
      weekday: 'short',
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      hour12: true
    })
  }

  return (
    <Card className="bg-gradient-to-r from-blue-50 to-indigo-50 border-blue-200">
      <CardHeader>
        <CardTitle className="flex items-center gap-2 text-blue-800">
          <Globe className="h-5 w-5" />
          Live Timezone Conversion Demo
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-4">
        <div className="flex items-center gap-4">
          <label className="text-sm font-medium text-gray-700">View in timezone:</label>
          <Select value={selectedTimezone} onValueChange={setSelectedTimezone}>
            <SelectTrigger className="w-[250px]">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              {timezones.map((tz) => (
                <SelectItem key={tz.value} value={tz.value}>
                  {tz.label}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div className="bg-white p-4 rounded-lg border">
            <div className="flex items-center gap-2 mb-2">
              <Clock className="h-4 w-4 text-green-600" />
              <span className="font-medium text-green-800">Start Time</span>
            </div>
            <p className="text-lg font-mono">{formatTimeInTimezone(eventStartTime, selectedTimezone)}</p>
            <p className="text-xs text-gray-500 mt-1">in {selectedTimezone}</p>
          </div>

          <div className="bg-white p-4 rounded-lg border">
            <div className="flex items-center gap-2 mb-2">
              <Clock className="h-4 w-4 text-red-600" />
              <span className="font-medium text-red-800">End Time</span>
            </div>
            <p className="text-lg font-mono">{formatTimeInTimezone(eventEndTime, selectedTimezone)}</p>
            <p className="text-xs text-gray-500 mt-1">in {selectedTimezone}</p>
          </div>
        </div>

        <div className="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
          <p className="text-sm text-yellow-800">
            <strong>Original Event Timezone:</strong> {originalTimezone}
          </p>
          <p className="text-xs text-yellow-700 mt-1">
            Times automatically convert when you change the timezone selector above.
          </p>
        </div>
      </CardContent>
    </Card>
  )
}
