import OfferController from './OfferController'
import OfferPdfController from './OfferPdfController'
import OfferTrackingController from './OfferTrackingController'

const Controllers = {
    OfferController: Object.assign(OfferController, OfferController),
    OfferPdfController: Object.assign(OfferPdfController, OfferPdfController),
    OfferTrackingController: Object.assign(OfferTrackingController, OfferTrackingController),
}

export default Controllers