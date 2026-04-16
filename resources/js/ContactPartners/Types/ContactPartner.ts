/**
 * ContactPartner type matching what Presentation\ContactPartnersManagement\Resources\ContactPartnerResource sends.
 * Single source of truth: matches backend Resource output
 */
export interface ContactPartner {
  id: number;
  name: string;
  workspaceId: number;
  title: string | null;
  phone: string | null;
  email: string | null;
  fax: string | null;
  imagePath: string | null;
  imageUrl: string | null;
  userId: number | null;
  displayName: string;
  createdAt: string | null;
  updatedAt: string | null;
}



