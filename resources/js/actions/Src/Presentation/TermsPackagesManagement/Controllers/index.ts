import Api from './Api'
import TermsPackageController from './TermsPackageController'

const Controllers = {
    Api: Object.assign(Api, Api),
    TermsPackageController: Object.assign(TermsPackageController, TermsPackageController),
}

export default Controllers