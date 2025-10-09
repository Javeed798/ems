'use client'

import { useParams, useRouter } from 'next/navigation'
import { useState } from 'react'
import { api } from '../../../../lib/api'
import { Button } from '../../../../components/ui/button'
import { useForm } from 'react-hook-form'
import { z } from 'zod'
import { zodResolver } from '@hookform/resolvers/zod'
import { Form, FormControl, FormField, FormItem, FormLabel, FormMessage } from '../../../../components/ui/form'
import { Input } from '../../../../components/ui/input'
import { Textarea } from '../../../../components/ui/textarea'

const schema = z.object({
  name: z.string().min(2),
  email: z.string().email(),
  phone: z.string().optional(),
  notes: z.string().optional(),
})
type FormData = z.infer<typeof schema>

export default function InvitePage() {
  const params = useParams<{ id: string }>()
  const router = useRouter()
  const eventId = Number(params?.id)
  const [submitting, setSubmitting] = useState(false)
  const [error, setError] = useState<string | null>(null)

  const form = useForm<FormData>({
    resolver: zodResolver(schema) as any,
    defaultValues: { name: '', email: '', phone: '', notes: '' },
  })

  async function onSubmit(values: FormData) {
    setSubmitting(true)
    setError(null)
    try {
      await api.registerAttendee(eventId, {
        name: values.name,
        email: values.email,
        phone: values.phone || undefined,
        notes: values.notes || undefined,
      })
      router.push(`/events/${eventId}`)
    } catch (e: any) {
      setError(e.message || 'Failed to invite attendee')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="max-w-xl mx-auto p-6 space-y-6">
      <div className="flex items-center justify-between">
        <h1 className="text-2xl font-semibold">Invite Attendee</h1>
        <Button variant="outline" onClick={() => router.push(`/events/${eventId}`)}>Back</Button>
      </div>
      {error && <p className="text-red-600 text-sm">{error}</p>}
      <Form {...form}>
        <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-4">
          <FormField control={form.control} name="name" render={({ field }) => (
            <FormItem>
              <FormLabel>Name</FormLabel>
              <FormControl>
                <Input placeholder="John Doe" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />
          <FormField control={form.control} name="email" render={({ field }) => (
            <FormItem>
              <FormLabel>Email</FormLabel>
              <FormControl>
                <Input type="email" placeholder="john@example.com" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />
          <FormField control={form.control} name="phone" render={({ field }) => (
            <FormItem>
              <FormLabel>Phone</FormLabel>
              <FormControl>
                <Input placeholder="+1234567890" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />
          <FormField control={form.control} name="notes" render={({ field }) => (
            <FormItem>
              <FormLabel>Notes</FormLabel>
              <FormControl>
                <Textarea rows={3} placeholder="Optional" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )} />
          <div className="pt-2">
            <Button type="submit" disabled={submitting}>{submitting ? 'Inviting...' : 'Send Invite'}</Button>
          </div>
        </form>
      </Form>
    </div>
  )
}


