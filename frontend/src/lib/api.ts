export type EventDto = {
  id: number;
  name: string;
  location: string;
  start_time: string;
  end_time: string;
  max_capacity: number;
  current_registrations: number;
  available_capacity: number;
  timezone: string;
  description?: string | null;
};

export type Paginated<T> = {
  data: T[];
  pagination: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    has_more_pages: boolean;
  };
};

export type AttendeeDto = {
  id: number;
  event_id: number;
  name: string;
  email: string;
  phone?: string | null;
  notes?: string | null;
  is_confirmed: boolean;
  registered_at: string;
};

const BASE_URL =
  process.env.NEXT_PUBLIC_API_BASE_URL || "http://localhost:8000/api";

async function request<T>(input: RequestInfo, init?: RequestInit): Promise<T> {
  const res = await fetch(input, {
    ...init,
    headers: { "Content-Type": "application/json", ...(init?.headers || {}) },
  });
  if (!res.ok) {
    let body: any;
    try {
      body = await res.json();
    } catch {
      /* noop */
    }
    const message = body?.message || `Request failed (${res.status})`;
    throw new Error(message);
  }
  return res.json() as Promise<T>;
}

export const api = {
  // Events
  listEvents(
    params: { per_page?: number; timezone?: string; page?: number } = {}
  ) {
    const q = new URLSearchParams();
    if (params.per_page) q.set("per_page", String(params.per_page));
    if (params.timezone) q.set("timezone", params.timezone);
    if (params.page) q.set("page", String(params.page));
    return request<{ message: string; data: Paginated<EventDto>; meta: any }>(
      `${BASE_URL}/events?${q.toString()}`
    );
  },

  getEvent(id: number, timezone?: string) {
    const q = new URLSearchParams();
    if (timezone) q.set("timezone", timezone);
    return request<{ message: string; data: EventDto; meta: any }>(
      `${BASE_URL}/events/${id}?${q.toString()}`
    );
  },

  createEvent(payload: {
    name: string;
    location: string;
    start_time: string;
    end_time: string;
    max_capacity: number;
    timezone?: string;
    description?: string;
  }) {
    return request<{ message: string; data: EventDto }>(`${BASE_URL}/events`, {
      method: "POST",
      body: JSON.stringify(payload),
    });
  },

  updateEvent(
    id: number,
    payload: {
      name?: string;
      location?: string;
      start_time?: string;
      end_time?: string;
      max_capacity?: number;
      timezone?: string;
      description?: string | null;
    }
  ) {
    return request<{ message: string; data: EventDto }>(
      `${BASE_URL}/events/${id}`,
      {
        method: "PUT",
        body: JSON.stringify(payload),
      }
    );
  },

  deleteEvent(id: number) {
    return request<{ message: string }>(`${BASE_URL}/events/${id}`, {
      method: "DELETE",
    });
  },

  // Attendees
  listAttendees(
    eventId: number,
    params: { per_page?: number; search?: string; page?: number } = {}
  ) {
    const q = new URLSearchParams();
    if (params.per_page) q.set("per_page", String(params.per_page));
    if (params.search) q.set("search", params.search);
    if (params.page) q.set("page", String(params.page));
    return request<{
      message: string;
      data: Paginated<AttendeeDto>;
      meta: any;
    }>(`${BASE_URL}/events/${eventId}/attendees?${q.toString()}`);
  },

  registerAttendee(
    eventId: number,
    payload: {
      name: string;
      email: string;
      phone?: string;
      notes?: string;
    }
  ) {
    return request<{ message: string; data: AttendeeDto }>(
      `${BASE_URL}/events/${eventId}/register`,
      {
        method: "POST",
        body: JSON.stringify(payload),
      }
    );
  },

  getAttendee(eventId: number, attendeeId: number) {
    return request<{ message: string; data: AttendeeDto; meta: any }>(
      `${BASE_URL}/events/${eventId}/attendees/${attendeeId}`
    );
  },

  updateAttendee(
    eventId: number,
    attendeeId: number,
    payload: {
      name?: string;
      email?: string;
      phone?: string | null;
      notes?: string | null;
    }
  ) {
    return request<{ message: string; data: AttendeeDto }>(
      `${BASE_URL}/events/${eventId}/attendees/${attendeeId}`,
      {
        method: "PUT",
        body: JSON.stringify(payload),
      }
    );
  },

  deleteAttendee(eventId: number, attendeeId: number) {
    return request<{ message: string }>(
      `${BASE_URL}/events/${eventId}/attendees/${attendeeId}`,
      {
        method: "DELETE",
      }
    );
  },

  confirmAttendee(eventId: number, attendeeId: number) {
    return request<{ message: string; data: AttendeeDto }>(
      `${BASE_URL}/events/${eventId}/attendees/${attendeeId}/confirm`,
      {
        method: "POST",
      }
    );
  },
};
