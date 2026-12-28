import { __ } from '../wp';
import { Button, Card, Skeleton, Spinner } from './ui';
import type { SkeletonLayoutKey, SkeletonNode } from '../types/skeleton';

interface ResourceStateProps {
  error: string;
  loading: boolean;
  label: string;
  onRetry: () => void;
  skeleton?: SkeletonLayoutKey | SkeletonNode;
}

export default function ResourceState({
  error,
  loading,
  label,
  onRetry,
  skeleton,
}: ResourceStateProps) {
  if (error) {
    return (
      <Card className="rtm-error">
        <p>{error}</p>
        <Button loading={loading} onClick={onRetry}>
          {__('Try again', 'my-plugin')}
        </Button>
      </Card>
    );
  }

  if (skeleton) {
    return <Skeleton layout={skeleton} label={label} />;
  }

  return (
    <div className="rtm-page--loading">
      <Spinner label={label} />
    </div>
  );
}
