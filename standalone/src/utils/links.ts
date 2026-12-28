const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const URL_LIKE = /^https?:\/\/\S+$/i;

export function valueHref(value: string): string {
  const text = value.trim();
  if (EMAIL.test(text)) return `mailto:${text}`;
  if (URL_LIKE.test(text)) return text;
  return '';
}
