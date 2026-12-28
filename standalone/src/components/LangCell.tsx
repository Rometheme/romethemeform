import { __ } from "../wp";
import type { FormItem, FormLanguage } from "../types/forms";

interface LangCellProps {
  item: FormItem;
  languages?: FormLanguage[];
}

function Flag({ language }: { language: FormLanguage }) {
  if (!language.flag) {
    return (
      <span className="dashicons dashicons-translation" aria-hidden="true" />
    );
  }

  return (
    <img
      className="rtm-lang-item__flag"
      src={language.flag}
      alt=""
      width={24}
      height={16}
      loading="lazy"
    />
  );
}

function ActionIcon({ kind }: { kind: "edit" | "add" }) {
  return (
    <span className="rtm-lang-item__icon" aria-hidden="true">
      <svg
        width="10"
        height="10"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        focusable="false"
      >
        {kind === "edit" ? (
          <path d="M17 3a2.83 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
        ) : (
          <path d="M12 5v14M5 12h14" />
        )}
      </svg>
    </span>
  );
}

/**
 * Kolom "Language": daftar bendera langsung, tanpa dropdown.
 * - bahasa sudah ada  -> bendera berwarna + ikon pensil (edit di Elementor)
 * - bahasa belum ada  -> bendera abu-abu + ikon plus (duplikat form ke bahasa itu)
 */
export default function LangCell({ item, languages = [] }: LangCellProps) {
  if (item.status === "trash") {
    return (
      <span className="rtm-lang-none" aria-hidden="true">
        —
      </span>
    );
  }

  const translations = item.translations ?? [];

  return (
    <div className="rtm-lang-list">
      {languages.map((language) => {
        const translation = translations.find(
          (entry) => entry.lang === language.slug,
        );

        if (!translation) return null;

        // Terjemahan sudah ada.
        if (translation.id) {
          const url =
            translation.editUrl ||
            (translation.id === item.id ? item.elementorUrl : "");

          if (!url) {
            return (
              <span
                key={language.slug}
                className="rtm-lang-item"
                title={language.name}
              >
                <Flag language={language} />
              </span>
            );
          }

          const label = `${__("Edit language", "my-plugin")}: ${language.name}`;

          return (
            <a
              key={language.slug}
              className="rtm-lang-item rtm-lang-item--edit"
              href={url}
              title={label}
              aria-label={label}
            >
              <Flag language={language} />
              <ActionIcon kind="edit" />
            </a>
          );
        }

        // Belum ada dan tidak bisa ditambah (tanpa izin).
        if (!translation.addUrl) {
          return (
            <span
              key={language.slug}
              className="rtm-lang-item rtm-lang-item--missing"
              title={language.name}
            >
              <Flag language={language} />
            </span>
          );
        }

        const label = `${__("Add language", "my-plugin")}: ${language.name}`;

        return (
          <a
            key={language.slug}
            className="rtm-lang-item rtm-lang-item--add"
            href={translation.addUrl}
            title={label}
            aria-label={label}
          >
            <Flag language={language} />
            <ActionIcon kind="add" />
          </a>
        );
      })}
    </div>
  );
}