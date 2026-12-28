interface CollapseProps {
  open: boolean;
  id?: string;
  className?: string;
  children?: any;
}

export default function Collapse({ open, id, className, children }: CollapseProps) {
  return (
    <div
      id={id}
      className={`rtm-collapse${open ? ' is-open' : ''}${className ? ` ${className}` : ''}`}
      aria-hidden={!open}
    >
      <div className="rtm-collapse__inner">{children}</div>
    </div>
  );
}
