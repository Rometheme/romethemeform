import { useRef, useState } from "../../wp";
import { Icon } from "./icons";

interface TextFieldProps {
  label: string;
  value: string;
  type?: "text" | "url" | "email" | "number" | "password";
  multiline?: boolean;
  rows?: number;
  placeholder?: string;
  description?: string;
  required?: boolean;
  autoFocus?: boolean;
  hideLabel?: boolean;
  disabled?: boolean;
  readOnly?: boolean;
  min?: number;
  max?: number;
  step?: number;
  maxLength?: number;
  action?: any;
  className?: string;
  onChange: (value: string) => void;
}

let uid = 0;

export default function TextField({
  label,
  value,
  type = "text",
  multiline,
  rows = 4,
  placeholder,
  description,
  disabled = false,
  readOnly = false,
  required,
  autoFocus,
  hideLabel,
  min,
  max,
  step,
  maxLength,
  action,
  className = "",
  onChange,
}: TextFieldProps) {
  const idRef = useRef("");
  if (!idRef.current) idRef.current = `rtm-field-${++uid}`;

  const [showPassword, setShowPassword] = useState(false);

  const id = idRef.current;
  const isPassword = type === "password";
  const inputType = isPassword && showPassword ? "text" : type;

  const handle = (e: Event) => onChange((e.target as HTMLInputElement).value);

  const passwordAction = isPassword && (
    <button
      type="button"
      className="rtm-field__password-toggle"
      aria-label={showPassword ? "Hide password" : "Show password"}
      aria-pressed={showPassword}
      disabled={disabled}
      onClick={() => setShowPassword((prev: boolean) => !prev)}
    >
      <Icon name={showPassword ? "eye-off" : "eye"} size={16} />
    </button>
  );

  const inputClass = `rtm-field__input${multiline ? " rtm-field__input--multiline" : ""}${passwordAction ? " rtm-field__input--has-action" : ""}`;

  const control = multiline ? (
    <textarea
      id={id}
      className={inputClass}
      value={value}
      rows={rows}
      placeholder={placeholder}
      required={required}
      onInput={handle}
      disabled={disabled}
      readOnly={readOnly}
    />
  ) : (
    <input
      id={id}
      type={inputType}
      className={inputClass}
      value={value}
      placeholder={placeholder}
      required={required}
      autoFocus={autoFocus}
      min={min}
      max={max}
      step={step}
      maxLength={maxLength}
      onInput={handle}
      disabled={disabled}
      readOnly={readOnly}
    />
  );

  const fieldAction = passwordAction || action;

  return (
    <div className={`rtm-field ${className}`.trim()}>
      <label
        className={`rtm-field__label${hideLabel ? " screen-reader-text" : ""}`}
        htmlFor={id}
      >
        {label}
      </label>

      {fieldAction ? (
        <div className="rtm-field__row">
          {control}
          {fieldAction}
        </div>
      ) : (
        control
      )}

      {description && <p className="rtm-field__description">{description}</p>}
    </div>
  );
}
