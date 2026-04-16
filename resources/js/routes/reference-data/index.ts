import paymentTerms from './payment-terms'
import deliveryTerms from './delivery-terms'
import shippingMethods from './shipping-methods'

const referenceData = {
    paymentTerms: Object.assign(paymentTerms, paymentTerms),
    deliveryTerms: Object.assign(deliveryTerms, deliveryTerms),
    shippingMethods: Object.assign(shippingMethods, shippingMethods),
}

export default referenceData