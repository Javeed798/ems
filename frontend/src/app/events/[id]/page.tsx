"use client";

import { useParams, useRouter, useSearchParams } from "next/navigation";
import { useCallback, useEffect, useMemo, useState } from "react";
import { api, AttendeeDto, EventDto } from "../../../lib/api";
import { Button } from "../../../components/ui/button";
import Link from "next/link";
import { useForm } from "react-hook-form";
import { z } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "../../../components/ui/form";
import { Input } from "../../../components/ui/input";
import { Textarea } from "../../../components/ui/textarea";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../../../components/ui/select";
import { TimezoneDemo } from "../../../components/demo/TimezoneDemo";

function formatDate(value?: string, timezone?: string) {
  if (!value) return "-";
  const date = new Date(value);
  if (timezone) {
    return date.toLocaleString("en-US", {
      timeZone: timezone,
      year: "numeric",
      month: "short",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    });
  }
  return date.toLocaleString();
}

export default function EventDetailPage() {
  const params = useParams<{ id: string }>();
  const router = useRouter();
  const search = useSearchParams();
  const eventId = Number(params?.id);

  const [event, setEvent] = useState<EventDto | null>(null);
  const [timezone, setTimezone] = useState(search.get("tz") || "Asia/Kolkata");
  const [loadingEvent, setLoadingEvent] = useState(true);
  const [attendees, setAttendees] = useState<AttendeeDto[]>([]);
  const [aLoading, setALoading] = useState(true);
  const [aError, setAError] = useState<string | null>(null);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(false);
  const [searchText, setSearchText] = useState("");
  const [regSubmitting, setRegSubmitting] = useState(false);
  const [regError, setRegError] = useState<string | null>(null);

  const regSchema = z.object({
    name: z.string().min(2, "Name must be at least 2 characters"),
    email: z.string().email("Enter a valid email"),
    phone: z.string().optional(),
    notes: z.string().optional(),
  });
  type RegForm = z.infer<typeof regSchema>;
  const regForm = useForm<RegForm>({
    resolver: zodResolver(regSchema),
    defaultValues: { name: "", email: "", phone: "", notes: "" },
  });

  const loadEvent = useCallback(async () => {
    setLoadingEvent(true);
    try {
      const res = await api.getEvent(eventId, timezone);
      setEvent(res.data);
    } catch (e) {
      // ignore
    } finally {
      setLoadingEvent(false);
    }
  }, [eventId, timezone]);

  const loadAttendees = useCallback(
    async (p = 1, s = "") => {
      setALoading(true);
      setAError(null);
      try {
        const res = await api.listAttendees(eventId, {
          per_page: 10,
          page: p,
          search: s || undefined,
        });
        setAttendees(res.data.data);
        setHasMore(res.data.pagination.has_more_pages);
      } catch (e: any) {
        setAError(e.message || "Failed to load attendees");
      } finally {
        setALoading(false);
      }
    },
    [eventId]
  );

  useEffect(() => {
    loadEvent();
  }, [loadEvent]);
  useEffect(() => {
    loadAttendees(page, searchText);
  }, [loadAttendees, page, searchText]);

  async function onRegister(values: RegForm) {
    setRegSubmitting(true);
    setRegError(null);
    try {
      await api.registerAttendee(eventId, {
        name: values.name,
        email: values.email,
        phone: values.phone || undefined,
        notes: values.notes || undefined,
      });
      await loadEvent();
      await loadAttendees(1, searchText);
      setPage(1);
    } catch (e: any) {
      setRegError(e.message || "Failed to register");
    } finally {
      setRegSubmitting(false);
    }
  }

  const capacityText = useMemo(() => {
    if (!event) return "";
    return `${event.current_registrations}/${event.max_capacity} (left: ${event.available_capacity})`;
  }, [event]);

  return (
    <div className="max-w-6xl mx-auto p-6 space-y-8">
      <div className="flex items-center justify-between">
        <Button variant="outline" onClick={() => router.push("/events")}>
          Back
        </Button>
        <Button
          variant="outline"
          onClick={() => router.push(`/events/${eventId}/invite`)}
        >
          Invite Attendees
        </Button>
        <div className="flex items-center gap-2">
          <select
            className="border rounded px-2 py-1"
            value={timezone}
            onChange={(e) => setTimezone(e.target.value)}
          >
            <option value="UTC">UTC</option>
            <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
            <option value="America/New_York">America/New_York</option>
            <option value="Europe/London">Europe/London</option>
          </select>
          <Button variant="outline" onClick={loadEvent}>
            Apply TZ
          </Button>
        </div>
      </div>

      <section className="border rounded p-4 space-y-2">
        {loadingEvent && <p>Loading event...</p>}
        {event && (
          <>
            <h1 className="text-xl font-semibold">{event.name}</h1>
            <p className="text-sm text-neutral-600">
              {event.location} • TZ: {event.timezone}
            </p>
            <p className="text-sm">
              Start: {formatDate(event.start_time, timezone)} | End:{" "}
              {formatDate(event.end_time, timezone)}
            </p>
            <p className="text-xs text-gray-500">
              Viewing in: {timezone} | Original: {event.timezone}
            </p>
            <p className="text-sm">Capacity: {capacityText}</p>
            {event.description && (
              <p className="text-sm pt-2">{event.description}</p>
            )}
            <div className="pt-2 flex items-center gap-2">
              <Button asChild variant="outline">
                <Link href={`/events/${event.id}/edit`}>Edit</Link>
              </Button>
              <Button
                variant="destructive"
                onClick={async () => {
                  if (!confirm("Delete this event?")) return;
                  try {
                    await api.deleteEvent(event.id);
                    router.push("/events");
                  } catch (e: any) {
                    alert(e.message || "Failed to delete event");
                  }
                }}
              >
                Delete
              </Button>
            </div>
          </>
        )}
      </section>

      {/* Timezone Conversion Demo */}
      {event && (
        <TimezoneDemo
          eventStartTime={event.start_time}
          eventEndTime={event.end_time}
          originalTimezone={event.timezone}
        />
      )}

      <section className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div className="border rounded p-4 space-y-3">
          <h2 className="font-medium">Register Attendee</h2>
          {regError && <p className="text-red-600 text-sm">{regError}</p>}
          <Form {...regForm}>
            <form
              onSubmit={regForm.handleSubmit(onRegister)}
              className="space-y-3"
            >
              <FormField
                control={regForm.control}
                name="name"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel>Name</FormLabel>
                    <FormControl>
                      <Input placeholder="John Doe" {...field} />
                    </FormControl>
                    <FormMessage />
                  </FormItem>
                )}
              />
              <FormField
                control={regForm.control}
                name="email"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel>Email</FormLabel>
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
              <FormField
                control={regForm.control}
                name="phone"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel>Phone</FormLabel>
                    <FormControl>
                      <Input placeholder="+1234567890" {...field} />
                    </FormControl>
                    <FormMessage />
                  </FormItem>
                )}
              />
              <FormField
                control={regForm.control}
                name="notes"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel>Notes</FormLabel>
                    <FormControl>
                      <Textarea rows={3} placeholder="Optional" {...field} />
                    </FormControl>
                    <FormMessage />
                  </FormItem>
                )}
              />
              <Button type="submit" disabled={regSubmitting}>
                {regSubmitting ? "Registering..." : "Register"}
              </Button>
            </form>
          </Form>
        </div>

        <div className="border rounded p-4 space-y-3">
          <div className="flex items-center justify-between gap-2">
            <h2 className="font-medium">Attendees</h2>
            <input
              value={searchText}
              onChange={(e) => setSearchText(e.target.value)}
              placeholder="Search name/email"
              className="border rounded px-2 py-1"
            />
          </div>

          {aLoading && <p>Loading attendees...</p>}
          {aError && <p className="text-red-600 text-sm">{aError}</p>}
          {!aLoading && !aError && (
            <div className="space-y-2">
              {attendees.map((a) => (
                <div key={a.id} className="border rounded p-3">
                  <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                    <div className="space-y-0.5">
                      <p className="font-medium">
                        {a.name}{" "}
                        {a.is_confirmed && (
                          <span className="text-green-600 text-xs">
                            ✓ Confirmed
                          </span>
                        )}
                      </p>
                      <p className="text-sm text-neutral-700">
                        {a.email}
                        {a.phone ? ` • ${a.phone}` : ""}
                      </p>
                      {a.notes && (
                        <p className="text-xs text-neutral-600">
                          Notes: {a.notes}
                        </p>
                      )}
                    </div>
                    <div className="flex items-center gap-2 text-sm">
                      <span className="text-xs text-neutral-500">
                        Registered: {formatDate(a.registered_at, timezone)}
                      </span>
                      <div className="flex gap-1">
                        {!a.is_confirmed && (
                          <Button
                            size="sm"
                            variant="outline"
                            onClick={async () => {
                              try {
                                await api.confirmAttendee(eventId, a.id);
                                await loadAttendees(page, searchText);
                              } catch (e: any) {
                                alert(e.message || "Failed to confirm");
                              }
                            }}
                          >
                            Confirm
                          </Button>
                        )}
                        <Button
                          size="sm"
                          variant="destructive"
                          onClick={async () => {
                            if (
                              !confirm(
                                `Delete attendee "${a.name}"? This action cannot be undone.`
                              )
                            )
                              return;
                            try {
                              await api.deleteAttendee(eventId, a.id);
                              await loadAttendees(page, searchText);
                            } catch (e: any) {
                              alert(e.message || "Failed to delete attendee");
                            }
                          }}
                        >
                          Delete
                        </Button>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}

          <div className="flex items-center justify-between pt-2">
            <Button
              variant="outline"
              onClick={() => setPage((p) => Math.max(1, p - 1))}
              disabled={page === 1}
            >
              Previous
            </Button>
            <span className="text-sm">Page {page}</span>
            <Button
              variant="outline"
              onClick={() => setPage((p) => p + 1)}
              disabled={!hasMore}
            >
              Next
            </Button>
          </div>
        </div>
      </section>
    </div>
  );
}
