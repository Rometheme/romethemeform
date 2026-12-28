import React from 'react';

interface CardProps {
  children?: React.ReactNode;
  className?: string;
  padding?: 'default' | 'none';
}

export function Card({ children, className = '', padding = 'default' }: CardProps) {
  return (
    <div className={`rtm-card${padding === 'none' ? ' rtm-card--flush' : ''} ${className}`.trim()}>
      {children}
    </div>
  );
}

export default Card;

export function CardHeader({ title, subtitle, action }: {
  title: string;
  subtitle?: string;
  action?: React.ReactNode;
}) {
  return (
    <div className="rtm-card__header">
      <div className="rtm-card__heading">
        <h3 className="rtm-card__title">{title}</h3>
        {subtitle && <p className="rtm-card__subtitle">{subtitle}</p>}
      </div>
      {action && <div className="rtm-card__actions">{action}</div>}
    </div>
  );
}

export function CardBody({ children, className = '' }: {
  children: React.ReactNode;
  className?: string;
}) {
  return <div className={`rtm-card__body ${className}`.trim()}>{children}</div>;
}