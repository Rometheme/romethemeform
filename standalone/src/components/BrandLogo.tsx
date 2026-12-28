interface BrandLogoProps {
  size?: 'md' | 'lg';
}

export default function BrandLogo({ size = 'lg' }: BrandLogoProps) {
  const pluginUrl = window.RTMFORM_DASHBOARD?.pluginUrl ?? '';

  return (
    <span className={`rtm-brand rtm-brand--${size}`}>
      {pluginUrl && (
        <img className="rtm-brand__mark" src={`${pluginUrl}assets/images/rform.svg`} alt="" />
      )}
      <span className="rtm-brand__text">
        RTM<span>Form</span>
      </span>
    </span>
  );
}
