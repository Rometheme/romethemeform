import { __, sprintf } from "../../wp";
import { Badge, Button, Drawer } from "../../components/ui";
import { valueHref } from "../../utils/links";
import type {
  FormEntryDetail,
  FormEntryFieldValue,
  FormEntryFile,
} from "../../types/forms";
import type { PostBulkAction } from "../../types/posts";

interface EntryDrawerProps {
  entry: FormEntryDetail | null;
  busy: boolean;
  onAction: (action: PostBulkAction, id: number) => void;
  onClose: () => void;
}

/* ---------- Location / Google Map helpers ---------- */

const LOCATION_KEY =
  /^(.+?)\[(address|latitude|longitude|place_id|country|province|city|postal_code)\]$/;

interface LocationData {
  lat?: string;
  lng?: string;
  address?: string;
  placeId?: string;
}

/** "rform-location[address]" -> "rform-location", selain itu null. */
function getLocationBase(key: string): string | null {
  const match = key.trim().match(LOCATION_KEY);
  return match ? match[1] : null;
}

/** Kelompokkan sub-field lokasi berdasarkan nama dasarnya. */
function buildLocations(
  fields: FormEntryDetail["fields"],
): Map<string, LocationData> {
  const groups = new Map<string, LocationData>();

  fields.forEach(({ key, value: rawValue }) => {
    const value = typeof rawValue === "string" ? rawValue : "";
    const match = key.trim().match(LOCATION_KEY);
    if (!match) return;

    const [, base, part] = match;
    const group = groups.get(base) ?? {};

    if (part === "latitude") group.lat = value;
    if (part === "longitude") group.lng = value;
    if (part === "address") group.address = value;
    if (part === "place_id") group.placeId = value;

    groups.set(base, group);
  });

  return groups;
}

function getMapUrls(loc: LocationData): { embed: string; open: string } | null {
  const hasCoords =
    !!loc.lat &&
    !!loc.lng &&
    !Number.isNaN(Number(loc.lat)) &&
    !Number.isNaN(Number(loc.lng));
  const query = hasCoords ? `${loc.lat},${loc.lng}` : loc.address;

  if (!query) return null;

  return {
    embed: `https://www.google.com/maps?q=${encodeURIComponent(query)}&z=16&output=embed`,
    open:
      `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(query)}` +
      (loc.placeId ? `&query_place_id=${encodeURIComponent(loc.placeId)}` : ""),
  };
}

/* ---------- Field value helpers ---------- */

const IMAGE_EXT = /\.(jpe?g|png|gif|webp|avif|svg|bmp)(\?.*)?$/i;

function isFileItem(item: unknown): item is FormEntryFile {
  return (
    typeof item === "object" &&
    item !== null &&
    typeof (item as FormEntryFile).url === "string"
  );
}

function isImageFile(file: FormEntryFile): boolean {
  return file.mime_type
    ? file.mime_type.startsWith("image/")
    : IMAGE_EXT.test(file.url);
}

/** Ekstensi file (huruf besar): dari URL, lalu nama file, lalu mime type. */
function getFileExtension(file: FormEntryFile): string {
  const fromUrl = file.url.split(/[?#]/)[0].match(/\.([a-z0-9]+)$/i)?.[1];
  const fromName = file.file_name?.match(/\.([a-z0-9]+)$/i)?.[1];
  const mimeSub = file.mime_type?.split("/")[1]?.split(/[+;]/)[0];
  const fromMime = mimeSub && mimeSub.length <= 5 ? mimeSub : undefined;

  return (fromUrl ?? fromName ?? fromMime ?? "").toUpperCase();
}

/** 182251 -> "178 KB" */
function formatFileSize(size: number | string): string {
  const bytes = Number(size);
  if (!Number.isFinite(bytes) || bytes <= 0) return "";

  const units = ["B", "KB", "MB", "GB"];
  const i = Math.min(
    Math.floor(Math.log(bytes) / Math.log(1024)),
    units.length - 1,
  );
  const value = bytes / 1024 ** i;

  return `${value >= 10 || i === 0 ? Math.round(value) : value.toFixed(1)} ${units[i]}`;
}

/** "PNG | 178 KB" */
function getFileMeta(file: FormEntryFile): string {
  return [getFileExtension(file), formatFileSize(file.file_size)]
    .filter(Boolean)
    .join(" | ");
}

function DocumentIcon() {
  return (
    <svg
      viewBox="0 0 24 24"
      width="24"
      height="24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.6"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" />
      <path d="M14 3v5h5" />
      <path d="M9 13h6M9 17h6" />
    </svg>
  );
}

function FileThumb({ file }: { file: FormEntryFile }) {
  if (isImageFile(file)) {
    return (
      <img
        className="rtm-entry-drawer__thumb"
        src={file.url}
        alt=""
        loading="lazy"
      />
    );
  }

  return (
    <span className="rtm-entry-drawer__thumb rtm-entry-drawer__thumb--icon">
      <DocumentIcon />
    </span>
  );
}

function TextValue({ text }: { text: string }) {
  const href = valueHref(text);

  return href ? (
    <a href={href} target="_blank" rel="noreferrer">
      {text}
    </a>
  ) : (
    <>{text || "—"}</>
  );
}

function FieldValue({ value }: { value: FormEntryFieldValue }) {
  if (!Array.isArray(value)) {
    return <TextValue text={value} />;
  }

  if (!value.length) {
    return <>—</>;
  }

  return (
    <ul className="rtm-entry-drawer__list">
      {value.map((item, index) => {
        if (!isFileItem(item)) {
          return (
            <li key={index}>
              <TextValue
                text={typeof item === "string" ? item : JSON.stringify(item)}
              />
            </li>
          );
        }

        const meta = getFileMeta(item);

        return (
          <li key={index}>
            <a
              href={item.url}
              target="_blank"
              rel="noreferrer"
              className="rtm-entry-drawer__file"
            >
              <FileThumb file={item} />
              <span className="rtm-entry-drawer__file-info">
                <span className="rtm-entry-drawer__file-name">
                  {item.file_name || item.url}
                </span>
                {meta && (
                  <span className="rtm-entry-drawer__file-meta">{meta}</span>
                )}
              </span>
            </a>
          </li>
        );
      })}
    </ul>
  );
}

/* ---------- Component ---------- */

export default function EntryDrawer({
  entry,
  busy,
  onAction,
  onClose,
}: EntryDrawerProps) {
  const footer = entry && (
    <div className="rtm-entry-drawer__actions">
      {entry.status === "trash" ? (
        <>
          <Button
            block
            icon="undo"
            disabled={busy}
            onClick={() => onAction("restore", entry.id)}
          >
            {__("Restore", "my-plugin")}
          </Button>
          <Button
            block
            variant="danger"
            icon="trash"
            disabled={busy}
            onClick={() => onAction("delete", entry.id)}
          >
            {__("Delete Permanently", "my-plugin")}
          </Button>
        </>
      ) : (
        <>
          <Button
            block
            variant="danger"
            icon="trash"
            disabled={busy}
            onClick={() => onAction("trash", entry.id)}
          >
            {__("Move to Trash", "my-plugin")}
          </Button>
          {entry.status === "spam" ? (
            <Button
              block
              icon="shield"
              disabled={busy}
              onClick={() => onAction("unspam", entry.id)}
            >
              {__("Not Spam", "my-plugin")}
            </Button>
          ) : (
            <Button
              block
              icon="shield"
              disabled={busy}
              onClick={() => onAction("spam", entry.id)}
            >
              {__("Mark as Spam", "my-plugin")}
            </Button>
          )}
        </>
      )}
    </div>
  );

  // Dihitung ulang setiap render, jadi aman untuk StrictMode.
  const locations = entry
    ? buildLocations(entry.fields)
    : new Map<string, LocationData>();
  const renderedMaps = new Set<string>();

  return (
    <Drawer
      open={!!entry}
      title={__("Submission Details", "my-plugin")}
      footer={footer}
      onClose={onClose}
    >
      {entry && (
        <div className="rtm-entry-drawer">
          <div className="rtm-entry-drawer__summary">
            <div className="rtm-entry-drawer__heading">
              <h3 className="rtm-entry-drawer__title">{entry.title}</h3>
              {!entry.read && (
                <Badge tone="warning">{__("Unread", "my-plugin")}</Badge>
              )}
              {entry.status === "spam" && (
                <Badge tone="danger">{__("Spam", "my-plugin")}</Badge>
              )}
            </div>
            <p className="rtm-entry-drawer__meta">
              {sprintf(__("Submitted on %s", "my-plugin"), entry.submittedAt)}
            </p>
            {entry.ip && (
              <p className="rtm-entry-drawer__meta">
                {sprintf(__("IP Address: %s", "my-plugin"), entry.ip)}
              </p>
            )}
            <p className="rtm-entry-drawer__meta">
              {entry.formTitle}
              {entry.referer && (
                <>
                  {" · "}
                  <a
                    href={entry.referer.url}
                    target="_blank"
                    rel="noreferrer"
                    className="rtm-linked-posts__link"
                  >
                    {entry.referer.title}
                  </a>
                </>
              )}
            </p>
          </div>

          {entry.fields.length ? (
            <dl className="rtm-entry-drawer__fields">
              {entry.fields.flatMap((field) => {
                const nodes: JSX.Element[] = [];
                const base = getLocationBase(field.key);

                // Tampilkan peta satu kali, tepat sebelum field lokasi yang pertama.
                if (base && !renderedMaps.has(base)) {
                  renderedMaps.add(base);
                  const urls = getMapUrls(locations.get(base) ?? {});

                  if (urls) {
                    nodes.push(
                      <div
                        key={`map-${base}`}
                        className="rtm-entry-drawer__field rtm-entry-drawer__field--map"
                      >
                        <dt>{__("Location Map", "my-plugin")}</dt>
                        <dd>
                          <iframe
                            className="rtm-entry-drawer__map"
                            src={urls.embed}
                            title={__("Location map", "my-plugin")}
                            loading="lazy"
                            referrerPolicy="no-referrer-when-downgrade"
                            allowFullScreen
                          />
                          <a href={urls.open} target="_blank" rel="noreferrer">
                            {__("Open in Google Maps", "my-plugin")}
                          </a>
                        </dd>
                      </div>,
                    );
                  }
                }

                nodes.push(
                  <div key={field.key} className="rtm-entry-drawer__field">
                    <dt>{field.label}</dt>
                    <dd>
                      <FieldValue value={field.value} />
                    </dd>
                  </div>,
                );

                return nodes;
              })}
            </dl>
          ) : (
            <p className="rtm-empty">
              {__("This submission has no data.", "my-plugin")}
            </p>
          )}
        </div>
      )}
    </Drawer>
  );
}
