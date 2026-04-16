import CatalogController from './CatalogController'
import CategoryTranslationController from './CategoryTranslationController'
import AttributeTranslationController from './AttributeTranslationController'
import ProductVariantNameController from './ProductVariantNameController'
import CustomProductNameController from './CustomProductNameController'

const Controllers = {
    CatalogController: Object.assign(CatalogController, CatalogController),
    CategoryTranslationController: Object.assign(CategoryTranslationController, CategoryTranslationController),
    AttributeTranslationController: Object.assign(AttributeTranslationController, AttributeTranslationController),
    ProductVariantNameController: Object.assign(ProductVariantNameController, ProductVariantNameController),
    CustomProductNameController: Object.assign(CustomProductNameController, CustomProductNameController),
}

export default Controllers