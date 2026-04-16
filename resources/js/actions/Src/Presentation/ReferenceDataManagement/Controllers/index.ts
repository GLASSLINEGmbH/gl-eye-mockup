import Api from './Api'
import PaymentTermTypeController from './PaymentTermTypeController'
import DeliveryTermTypeController from './DeliveryTermTypeController'
import ShippingMethodTypeController from './ShippingMethodTypeController'

const Controllers = {
    Api: Object.assign(Api, Api),
    PaymentTermTypeController: Object.assign(PaymentTermTypeController, PaymentTermTypeController),
    DeliveryTermTypeController: Object.assign(DeliveryTermTypeController, DeliveryTermTypeController),
    ShippingMethodTypeController: Object.assign(ShippingMethodTypeController, ShippingMethodTypeController),
}

export default Controllers