"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { Pencil, Trash2, Eye, Plus } from "lucide-react";
import { api, EventDto } from "../../lib/api";
import { Button } from "../../components/ui/button";
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "../../components/ui/card";
import { Badge } from "../../components/ui/badge";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../../components/ui/select";
import { Header } from "../../components/layout/Header";
import {
  EventFormModal,
  EventFormData,
} from "../../components/events/EventFormModal";
import { ConfirmDialog } from "../../components/shared/ConfirmDialog";

function formatDate(value: string, timezone: string) {
  return new Date(value).toLocaleString('en-US', {
    timeZone: timezone,
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  });
}

export default function EventsPage() {
  const [events, setEvents] = useState<EventDto[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(false);
  const [timezone, setTimezone] = useState("Asia/Kolkata");

  // Create modal state
  const [createOpen, setCreateOpen] = useState(false);
  const [creating, setCreating] = useState(false);

  // Edit modal state
  const [editOpen, setEditOpen] = useState(false);
  const [editingEvent, setEditingEvent] = useState<EventDto | null>(null);
  const [editing, setEditing] = useState(false);

  // Delete confirmation state
  const [deleteOpen, setDeleteOpen] = useState(false);
  const [deletingId, setDeletingId] = useState<number | null>(null);

  async function load(p = 1) {
    setLoading(true);
    setError(null);
    try {
      const res = await api.listEvents({ per_page: 9, page: p, timezone });
      setEvents(res.data.data);
      setHasMore(res.data.pagination.has_more_pages);
    } catch (e: any) {
      setError(e.message || "Failed to load events");
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    load(page);
  }, [page, timezone]);

  async function handleCreateEvent(data: EventFormData) {
    setCreating(true);
    try {
      // Format datetime-local to match backend format: "2026-06-15T09:00:00+05:30"
      // The datetime-local gives us "2026-06-15T09:00", we need to add seconds
      const startTime = data.start_time_local.length === 16 
        ? `${data.start_time_local}:00` 
        : data.start_time_local;
      const endTime = data.end_time_local.length === 16 
        ? `${data.end_time_local}:00` 
        : data.end_time_local;
      
      await api.createEvent({
        name: data.name,
        location: data.location,
        start_time: startTime,
        end_time: endTime,
        max_capacity: data.max_capacity,
        timezone: data.timezone,
        description: data.description || undefined,
      });
      setCreateOpen(false);
      await load(1);
      setPage(1);
    } catch (e: any) {
      alert(e.message || "Failed to create event");
    } finally {
      setCreating(false);
    }
  }

  async function handleEditEvent(data: EventFormData) {
    if (!editingEvent) return;
    setEditing(true);
    try {
      // Format datetime-local to match backend format: "2026-06-15T09:00:00+05:30"
      // The datetime-local gives us "2026-06-15T09:00", we need to add seconds
      const startTime = data.start_time_local.length === 16 
        ? `${data.start_time_local}:00` 
        : data.start_time_local;
      const endTime = data.end_time_local.length === 16 
        ? `${data.end_time_local}:00` 
        : data.end_time_local;
      
      await api.updateEvent(editingEvent.id, {
        name: data.name,
        location: data.location,
        start_time: startTime,
        end_time: endTime,
        max_capacity: data.max_capacity,
        timezone: data.timezone,
        description: data.description || null,
      });
      setEditOpen(false);
      setEditingEvent(null);
      await load(page);
    } catch (e: any) {
      alert(e.message || "Failed to update event");
    } finally {
      setEditing(false);
    }
  }

  async function openEditModal(event: EventDto) {
    setEditingEvent(event);
    setEditOpen(true);
  }

  function openDeleteDialog(id: number) {
    setDeletingId(id);
    setDeleteOpen(true);
  }

  async function handleDeleteEvent() {
    if (!deletingId) return;
    try {
      await api.deleteEvent(deletingId);
      setDeleteOpen(false);
      setDeletingId(null);
      await load(page);
    } catch (e: any) {
      alert(e.message || "Failed to delete event");
    }
  }

  return (
    <>
      <Header />
      <div className="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          {/* Page Header */}
          <div className="flex items-center justify-between mb-8">
            <div>
              <h1 className="text-3xl font-bold text-gray-900">
                Upcoming Events
              </h1>
              <p className="text-gray-600 mt-1">
                Browse and manage all your events (showing in {timezone})
              </p>
            </div>
            <div className="flex items-center gap-3">
              <Select value={timezone} onValueChange={setTimezone}>
                <SelectTrigger className="w-[200px]">
                  <SelectValue placeholder="Timezone" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="UTC">UTC</SelectItem>
                  <SelectItem value="Asia/Kolkata">
                    Asia/Kolkata (IST)
                  </SelectItem>
                  <SelectItem value="America/New_York">
                    America/New_York (EST)
                  </SelectItem>
                  <SelectItem value="Europe/London">Europe/London (GMT)</SelectItem>
                  <SelectItem value="Asia/Tokyo">Asia/Tokyo (JST)</SelectItem>
                  <SelectItem value="Australia/Sydney">Australia/Sydney (AEDT)</SelectItem>
                </SelectContent>
              </Select>
              <Button onClick={() => setCreateOpen(true)}>
                <Plus className="mr-2 h-4 w-4" />
                Create Event
              </Button>
            </div>
          </div>

          {/* Loading & Error States */}
          {loading && (
            <div className="text-center py-12">
              <p className="text-gray-500">Loading events...</p>
            </div>
          )}
          {error && (
            <div className="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
              <p className="text-red-600">{error}</p>
            </div>
          )}

          {/* Events Grid */}
          {!loading && !error && (
            <>
              {events.length === 0 ? (
                <Card className="text-center py-12">
                  <CardContent>
                    <p className="text-gray-500 mb-4">No events found</p>
                    <Button onClick={() => setCreateOpen(true)}>
                      <Plus className="mr-2 h-4 w-4" />
                      Create Your First Event
                    </Button>
                  </CardContent>
                </Card>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                  {events.map((event) => (
                    <Card
                      key={event.id}
                      className="bg-white shadow-md hover:shadow-lg transition-shadow"
                    >
                      <CardHeader>
                        <CardTitle className="line-clamp-1">
                          {event.name}
                        </CardTitle>
                        <p className="text-sm text-gray-600">
                          {event.location}
                        </p>
                      </CardHeader>
                      <CardContent className="space-y-3">
                        <div className="space-y-1 text-sm">
                          <p className="text-gray-700">
                            <span className="font-medium">Start:</span>{" "}
                            {formatDate(event.start_time, timezone)}
                          </p>
                          <p className="text-gray-700">
                            <span className="font-medium">End:</span>{" "}
                            {formatDate(event.end_time, timezone)}
                          </p>
                          <p className="text-xs text-gray-500 mt-1">
                            Timezone: {timezone} | Original: {event.timezone}
                          </p>
                          <div className="flex items-center justify-between pt-2">
                            <Badge
                              variant={
                                event.available_capacity > 0
                                  ? "secondary"
                                  : "destructive"
                              }
                            >
                              {event.current_registrations}/{event.max_capacity}{" "}
                              Registered
                            </Badge>
                            <span className="text-xs text-gray-500">
                              {event.available_capacity} spots left
                            </span>
                          </div>
                        </div>

                        <div className="grid grid-cols-3 gap-2 pt-2">
                          <Button asChild variant="outline" size="sm">
                            <Link href={`/events/${event.id}`}>
                              <Eye className="h-4 w-4" />
                            </Link>
                          </Button>
                          <Button
                            variant="outline"
                            size="sm"
                            onClick={() => openEditModal(event)}
                          >
                            <Pencil className="h-4 w-4" />
                          </Button>
                          <Button
                            variant="destructive"
                            size="sm"
                            onClick={() => openDeleteDialog(event.id)}
                          >
                            <Trash2 className="h-4 w-4" />
                          </Button>
                        </div>
                      </CardContent>
                    </Card>
                  ))}
                </div>
              )}

              {/* Pagination */}
              {events.length > 0 && (
                <div className="flex items-center justify-center gap-4 mt-8">
                  <Button
                    variant="outline"
                    onClick={() => setPage((p) => Math.max(1, p - 1))}
                    disabled={page === 1}
                  >
                    Previous
                  </Button>
                  <span className="text-sm text-gray-600">Page {page}</span>
                  <Button
                    variant="outline"
                    onClick={() => setPage((p) => p + 1)}
                    disabled={!hasMore}
                  >
                    Next
                  </Button>
                </div>
              )}
            </>
          )}
        </div>
      </div>

      {/* Create Event Modal */}
      <EventFormModal
        open={createOpen}
        onOpenChange={setCreateOpen}
        onSubmit={handleCreateEvent}
        mode="create"
        submitting={creating}
      />

      {/* Edit Event Modal */}
      <EventFormModal
        open={editOpen}
        onOpenChange={setEditOpen}
        onSubmit={handleEditEvent}
        initialData={editingEvent}
        mode="edit"
        submitting={editing}
      />

      {/* Delete Confirmation Dialog */}
      <ConfirmDialog
        open={deleteOpen}
        onOpenChange={setDeleteOpen}
        onConfirm={handleDeleteEvent}
        title="Delete Event"
        description="Are you sure you want to delete this event? This action cannot be undone and all attendee data will be lost."
        confirmText="Delete"
        cancelText="Cancel"
      />
    </>
  );
}
