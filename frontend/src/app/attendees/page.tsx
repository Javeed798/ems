"use client";

import { useEffect, useState } from "react";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { z } from "zod";
import { Users, Plus } from "lucide-react";
import { api, EventDto } from "../../lib/api";
import { Button } from "../../components/ui/button";
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "../../components/ui/card";
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "../../components/ui/form";
import { Input } from "../../components/ui/input";
import { Textarea } from "../../components/ui/textarea";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../../components/ui/select";
import { Header } from "../../components/layout/Header";

const attendeeSchema = z.object({
  event_id: z.string().min(1, "Please select an event"),
  name: z.string().min(2, "Name must be at least 2 characters"),
  email: z.string().email("Please enter a valid email"),
  phone: z.string().optional(),
  notes: z.string().optional(),
});

type AttendeeFormData = z.infer<typeof attendeeSchema>;

export default function AttendeesPage() {
  const [events, setEvents] = useState<EventDto[]>([]);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [success, setSuccess] = useState(false);

  const form = useForm<AttendeeFormData>({
    resolver: zodResolver(attendeeSchema) as any,
    defaultValues: {
      event_id: "",
      name: "",
      email: "",
      phone: "",
      notes: "",
    },
  });

  useEffect(() => {
    loadEvents();
  }, []);

  async function loadEvents() {
    setLoading(true);
    try {
      const res = await api.listEvents({ per_page: 100, page: 1 });
      setEvents(res.data.data);
    } catch (e: any) {
      console.error("Failed to load events:", e);
    } finally {
      setLoading(false);
    }
  }

  async function onSubmit(data: AttendeeFormData) {
    setSubmitting(true);
    setSuccess(false);
    try {
      await api.registerAttendee(Number(data.event_id), {
        name: data.name,
        email: data.email,
        phone: data.phone || undefined,
        notes: data.notes || undefined,
      });
      setSuccess(true);
      form.reset({
        event_id: data.event_id,
        name: "",
        email: "",
        phone: "",
        notes: "",
      });
      setTimeout(() => setSuccess(false), 3000);
    } catch (e: any) {
      alert(e.message || "Failed to register attendee");
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <>
      <Header />
      <div className="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          {/* Page Header */}
          <div className="mb-8">
            <div className="flex items-center gap-3 mb-2">
              <Users className="h-8 w-8 text-blue-600" />
              <h1 className="text-3xl font-bold text-gray-900">
                Register Attendee
              </h1>
            </div>
            <p className="text-gray-600">Add a new attendee to an event</p>
          </div>

          {/* Registration Form */}
          <Card className="bg-white shadow-lg">
            <CardHeader>
              <CardTitle>Attendee Information</CardTitle>
            </CardHeader>
            <CardContent>
              {success && (
                <div className="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                  <p className="text-green-700 font-medium">
                    ✓ Attendee registered successfully!
                  </p>
                </div>
              )}

              <Form {...form}>
                <form
                  onSubmit={form.handleSubmit(onSubmit)}
                  className="space-y-6"
                >
                  <FormField
                    control={form.control}
                    name="event_id"
                    render={({ field }) => (
                      <FormItem>
                        <FormLabel>Select Event *</FormLabel>
                        <Select
                          value={field.value}
                          onValueChange={field.onChange}
                        >
                          <FormControl>
                            <SelectTrigger>
                              <SelectValue placeholder="Choose an event..." />
                            </SelectTrigger>
                          </FormControl>
                          <SelectContent>
                            {loading ? (
                              <SelectItem value="loading" disabled>
                                Loading events...
                              </SelectItem>
                            ) : events.length === 0 ? (
                              <SelectItem value="none" disabled>
                                No events available
                              </SelectItem>
                            ) : (
                              events.map((event) => (
                                <SelectItem
                                  key={event.id}
                                  value={String(event.id)}
                                >
                                  {event.name} - {event.location} (
                                  {event.available_capacity} spots left)
                                </SelectItem>
                              ))
                            )}
                          </SelectContent>
                        </Select>
                        <FormMessage />
                      </FormItem>
                    )}
                  />

                  <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <FormField
                      control={form.control}
                      name="name"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel>Full Name *</FormLabel>
                          <FormControl>
                            <Input placeholder="John Doe" {...field} />
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />

                    <FormField
                      control={form.control}
                      name="email"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel>Email Address *</FormLabel>
                          <FormControl>
                            <Input
                              type="email"
                              placeholder="john@example.com"
                              {...field}
                            />
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />
                  </div>

                  <FormField
                    control={form.control}
                    name="phone"
                    render={({ field }) => (
                      <FormItem>
                        <FormLabel>Phone Number (Optional)</FormLabel>
                        <FormControl>
                          <Input placeholder="+1 234 567 8900" {...field} />
                        </FormControl>
                        <FormMessage />
                      </FormItem>
                    )}
                  />

                  <FormField
                    control={form.control}
                    name="notes"
                    render={({ field }) => (
                      <FormItem>
                        <FormLabel>Additional Notes (Optional)</FormLabel>
                        <FormControl>
                          <Textarea
                            rows={4}
                            placeholder="Any special requirements or notes..."
                            {...field}
                          />
                        </FormControl>
                        <FormMessage />
                      </FormItem>
                    )}
                  />

                  <div className="flex justify-end gap-3 pt-4">
                    <Button
                      type="button"
                      variant="outline"
                      onClick={() => form.reset()}
                      disabled={submitting}
                    >
                      Clear Form
                    </Button>
                    <Button type="submit" disabled={submitting || loading}>
                      {submitting ? (
                        "Registering..."
                      ) : (
                        <>
                          <Plus className="mr-2 h-4 w-4" />
                          Register Attendee
                        </>
                      )}
                    </Button>
                  </div>
                </form>
              </Form>
            </CardContent>
          </Card>
        </div>
      </div>
    </>
  );
}
