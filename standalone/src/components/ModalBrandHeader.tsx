import BrandLogo from './BrandLogo';

interface ModalBrandHeaderProps {
  title: string;
}

export default function ModalBrandHeader({ title }: ModalBrandHeaderProps) {
  return (
    <header className="rtm-modal-brand">
      <BrandLogo size="md" />
      <span className="rtm-modal-brand__divider" aria-hidden="true" />
      <h2 className="rtm-modal-brand__title">{title}</h2>
    </header>
  );
}
