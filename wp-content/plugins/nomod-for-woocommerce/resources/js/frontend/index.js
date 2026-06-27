import { __ } from "@wordpress/i18n";
import { registerPaymentMethod } from "@woocommerce/blocks-registry";
import { decodeEntities } from "@wordpress/html-entities";
import { getSetting } from "@woocommerce/settings";

// WooCommerce Blocks exposes payment method data with the key format: {payment_method_name}_data
// For payment method 'nomod', the data is available as 'nomod_data'
const settings = getSetting("nomod_data", {});
const defaultLabel = __("Nomod", "woo-gutenberg-products-block");
const label = decodeEntities(settings.title) || defaultLabel;
const icons = settings.icons || [];

/**
 * Payment Icons component
 * Renders payment method icons next to the label
 */
const PaymentIcons = () => {
  if (!icons || icons.length === 0) {
    return null;
  }

  return (
    <div className="nomod-payment-icons">
      {icons.map((icon, index) => (
        <img
          key={icon.key || index}
          src={icon.url}
          alt={icon.name || ""}
          className="nomod-payment-icon"
        />
      ))}
    </div>
  );
};

/**
 * Content component
 */
const Content = () => {
  return decodeEntities(settings.description || "");
};

/**
 * Label component
 *
 * @param {*} props Props from payment API.
 */
const Label = (props) => {
  const { PaymentMethodLabel } = props.components;
  return (
    <div className="nomod-payment-method-label-wrapper">
      <div className="nomod-payment-method-title">
        <PaymentMethodLabel text={label} />
      </div>
      <PaymentIcons />
    </div>
  );
};

/**
 * Nomod payment method config object.
 */
const Nomod = {
  name: "nomod",
  label: <Label />,
  content: <Content />,
  edit: <Content />,
  canMakePayment: () => true,
  ariaLabel: label,
  supports: {
    features: settings.supports,
  },
};

registerPaymentMethod(Nomod);
