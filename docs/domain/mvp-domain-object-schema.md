# MVP Domain Object Schema

## Courier

A courier represents the organization transporting shipments.

| Field        | Type      | Rules                                                       |
| ---          | ---       | ---                                                         |
| `id`         | bigint    | Primary key                                                 |
| `name`       | string    | Required and unique; for example, `Silver Sails Express`    |
| `code`       | string    | Required and unique; short machine identifier such as `SSE` |
| `created_at` | timestamp | Laravel-managed                                             |
| `updated_at` | timestamp | Laravel-managed                                             |

Courier codes are stored in uppercase. The code is suitable for seeds and
internal references, while the name is shown to users.

A dedicated courier object is justified because the admin overview groups
shipments by courier. It also provides a natural record for the admin interface
to manage without embedding repeated courier details in every shipment.

## Shipment

A shipment represents one trackable delivery.

| Field                   | Type                | Rules                                     |
| ---                     | ---                 | ---                                       |
| `id`                    | bigint              | Internal primary key                      |
| `courier_id`            | bigint              | Required foreign key to `couriers.id`     |
| `tracking_number`       | string              | Required and globally unique              |
| `origin`                | string              | Required, human-readable city or location |
| `destination`           | string              | Required, human-readable city or location |
| `recipient_name`        | string, nullable    | Optional display information              |
| `description`           | string, nullable    | Optional package description              |
| `estimated_delivery_at` | timestamp, nullable | Optional delivery estimate                |
| `created_at`            | timestamp           | Laravel-managed                           |
| `updated_at`            | timestamp           | Laravel-managed                           |

The tracking number is the shipment's public identifier. The numeric primary
key remains an internal implementation detail. Tracking numbers are globally
unique across every courier, rather than unique only within a courier.

Before storage and lookup, a tracking number is normalized by:

1. Trimming surrounding whitespace.
2. Converting letters to uppercase.
3. Preserving meaningful internal punctuation such as hyphens.

Suggested string lengths are:

```text
tracking_number:  64
origin:          255
destination:     255
recipient_name:  255
description:     255
```

Full sender and postal-address objects are unnecessary for this MVP.
Human-readable origin and destination values contain enough information for the
public tracking page while keeping the model focused.

## TrackingEvent

A tracking event represents one chronological update in a shipment's journey.

| Field         | Type             | Rules                                           |
| ---           | ---              | ---                                             |
| `id`          | bigint           | Primary key                                     |
| `shipment_id` | bigint           | Required foreign key to `shipments.id`          |
| `status`      | string enum      | Required                                        |
| `description` | string           | Required, user-facing explanation               |
| `location`    | string, nullable | Location where the event occurred               |
| `occurred_at` | timestamp        | Required business timestamp                     |
| `created_at`  | timestamp        | When the event was entered into the application |
| `updated_at`  | timestamp        | Laravel-managed                                 |

The initial status vocabulary is:

| Stored value       | Public label       |
| ---                | ---                |
| `label_created`    | Label created      |
| `picked_up`        | Picked up          |
| `in_transit`       | In transit         |
| `out_for_delivery` | Out for delivery   |
| `delivered`        | Delivered          |
| `exception`        | Delivery exception |

The enum supplies a consistent state for presentation and filtering. The event
description communicates the specific update that the enum cannot express. For
example:

```text
status:      in_transit
description: Shipment departed the regional sorting facility
location:    Hamburg, Germany
occurred_at: 2026-07-27 21:35:00
```

### Current shipment status

The shipment `status` is derived from its newest tracking event:

```text
current status = status of the newest tracking event
```

Events are ordered by:

```text
occurred_at DESC, id DESC
```

The `id` is a deterministic secondary sort when two events have the same
business timestamp.

A shipment with no events has the implicit presentation state:

```text
Awaiting tracking information
```

That state is not persisted as a synthetic tracking event.

## User

A user exists only for admin authentication and is not part of the shipping
domain.

| Field            | Type             | Rules                                                       |
|------------------|------------------|-------------------------------------------------------------|
| `id`             | bigint           | Primary key                                                 |
| `username`       | string           | Required and unique                                         |
| `password`       | string           | Required; stored using Laravel's password hashing           |
| `remember_token` | string, nullable | Retained if standard Laravel session authentication uses it |
| `created_at`     | timestamp        | Laravel-managed                                             |
| `updated_at`     | timestamp        | Laravel-managed                                             |

The known username and plaintext password are supplied when seeding the
learning environment. The database still stores Laravel's password hash rather
than the plaintext password.

## Constraints and indexes

The important database constraints are:

```text
couriers.name              UNIQUE
couriers.code              UNIQUE
shipments.tracking_number  UNIQUE
users.username             UNIQUE

shipments.courier_id         FOREIGN KEY
tracking_events.shipment_id  FOREIGN KEY
```

Useful supporting indexes are:

```text
shipments(courier_id)
tracking_events(shipment_id, occurred_at)
```

Deleting a shipment cascades to its tracking events because those events have
no meaning without their shipment. Deleting a courier is restricted while it
still has shipments, which prevents an ordinary courier-management action from
removing an entire collection of shipment records.

## Eloquent relationships

The intended Eloquent relationships are:

```php
<?php
// Courier
hasMany(Shipment::class);

// Shipment
belongsTo(Courier::class);
hasMany(TrackingEvent::class);
hasOne(TrackingEvent::class)->latestOfMany('occurred_at');

// TrackingEvent
belongsTo(Shipment::class);
```

The application should apply the `occurred_at DESC, id DESC` ordering when
loading a full event history. The latest-event relationship represents the
shipment's current status.

## Conceptual public representation

A shipment exposed to the tracking user conceptually has this shape:

```json
{
  "tracking_number": "SSE-2026-000042",
  "courier": {
    "code": "SSE",
    "name": "Silver Sails Express"
  },
  "origin": "Hamburg, Germany",
  "destination": "Edinburgh, United Kingdom",
  "recipient_name": "Ada Lovelace",
  "description": "One parcel",
  "estimated_delivery_at": "2026-07-30T18:00:00Z",
  "current_status": "in_transit",
  "events": [
    {
      "status": "in_transit",
      "description": "Shipment departed the regional sorting facility",
      "location": "Hamburg, Germany",
      "occurred_at": "2026-07-27T21:35:00Z"
    }
  ]
}
```
