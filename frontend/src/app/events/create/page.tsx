'use client'

import { useRouter } from 'next/navigation'
import { useState } from 'react'
import { api } from '../../../lib/api'
import { Button } from '../../../components/ui/button'
import { useForm } from 'react-hook-form'
import { z } from 'zod'
import { Form, FormControl, FormDescription, FormField, FormItem, FormLabel, FormMessage } from '../../../components/ui/form'
import { Input } from '../../../components/ui/input'
import { Textarea } from '../../../components/ui/textarea'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '../../../components/ui/select'
import { zodResolver } from '@hookform/resolvers/zod'

const schema = z.object({
  name: z.string().min(3, 'Name must be at least 3 characters'),
  location: z.string().min(3, 'Location must be at least 3 characters'),
  start_time: z.string().min(1, 'Start time is required'),
  end_time: z.string().min(1, 'End time is required'),
  max_capacity: z.coerce.number().int().min(1, 'Capacity must be >= 1'),
  timezone: z.string().min(1, 'Timezone is required'),
  description: z.string().optional(),
})

type FormData = z.infer<typeof schema>

export default function CreateEventPage() {
  const router = useRouter()
  const [submitting, setSubmitting] = useState(false)
  const [error, setError] = useState<string | null>(null)

  const form = useForm<FormData>({
    resolver: zodResolver(schema) as any,
    defaultValues: {
      name: '',
      location: '',
      start_time: '',
      end_time: '',
      max_capacity: 100,
      timezone: 'Asia/Kolkata',
      description: '',
    },
  })

  async function onSubmit(values: FormData) {
    setSubmitting(true)
    setError(null)
    try {
      await api.createEvent({
        name: values.name,
        location: values.location,
        start_time: values.start_time,
        end_time: values.end_time,
        max_capacity: values.max_capacity,
        timezone: values.timezone,
        description: values.description || undefined,
      })
      router.push('/events')
    } catch (e: any) {
      setError(e.message || 'Failed to create event')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="max-w-2xl mx-auto p-6 space-y-6">
      <h1 className="text-2xl font-semibold">Create Event</h1>
      {error && <p className="text-red-600 text-sm">{error}</p>}
      <Form {...form}>
        <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-4">
          <FormField control={form.control} name="name" render={({ field }) => (
            <FormItem>
              <FormLabel>Name</FormLabel>
              <FormControl>
                <Input placeholder="Event name" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />

          <FormField control={form.control} name="location" render={({ field }) => (
            <FormItem>
              <FormLabel>Location</FormLabel>
              <FormControl>
                <Input placeholder="Venue / City" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <FormField control={form.control} name="start_time" render={({ field }) => (
              <FormItem>
                <FormLabel>Start Time (ISO)</FormLabel>
                <FormControl>
                  <Input placeholder="2026-06-15T09:00:00+05:30" {...field} />
                </FormControl>
                <FormDescription>Use ISO string including timezone offset.</FormDescription>
                <FormMessage />
              </FormItem>
            )} />

            <FormField control={form.control} name="end_time" render={({ field }) => (
              <FormItem>
                <FormLabel>End Time (ISO)</FormLabel>
                <FormControl>
                  <Input placeholder="2026-06-15T17:00:00+05:30" {...field} />
                </FormControl>
                <FormMessage />
              </FormItem>
            )} />
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <FormField control={form.control} name="max_capacity" render={({ field }) => (
              <FormItem>
                <FormLabel>Max Capacity</FormLabel>
                <FormControl>
                  <Input type="number" min={1} placeholder="500" {...field} />
                </FormControl>
                <FormMessage />
              </FormItem>
            )} />

            <FormField control={form.control} name="timezone" render={({ field }) => (
              <FormItem>
                <FormLabel>Timezone</FormLabel>
                <Select value={field.value} onValueChange={field.onChange}>
                  <FormControl>
                    <SelectTrigger>
                      <SelectValue placeholder="Timezone" />
                    </SelectTrigger>
                  </FormControl>
                  <SelectContent>
                    <SelectItem value="Asia/Kolkata">Asia/Kolkata (IST)</SelectItem>
                    <SelectItem value="UTC">UTC</SelectItem>
                    <SelectItem value="America/New_York">America/New_York</SelectItem>
                    <SelectItem value="Europe/London">Europe/London</SelectItem>
                  </SelectContent>
                </Select>
                <FormMessage />
              </FormItem>
            )} />
          </div>

          <FormField control={form.control} name="description" render={({ field }) => (
            <FormItem>
              <FormLabel>Description</FormLabel>
              <FormControl>
                <Textarea rows={3} placeholder="Optional" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />

          <div className="pt-2">
            <Button type="submit" disabled={submitting}>{submitting ? 'Creating...' : 'Create Event'}</Button>
          </div>
        </form>
      </Form>
    </div>
  )
}


