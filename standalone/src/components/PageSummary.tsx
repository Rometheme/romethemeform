import { __, sprintf } from '../wp';

interface PageSummaryProps {
  total: number;
  active: number;
  noun: string;
  activeLabel?: string;
}

export default function PageSummary({ total, active, noun, activeLabel = __('Active', 'my-plugin') }: PageSummaryProps) {
  return (
    <span className="rtm-page-summary">
      {sprintf(__('%1$d Total of %2$s', 'my-plugin'), total, noun)}
      <span className="rtm-page-summary__active">{`${active} ${activeLabel}`}</span>
    </span>
  );
}
