export type Gender = 'male' | 'female' | 'other';
export type PetGender = 'male' | 'female' | 'unknown';
export type PetStatus = 'active' | 'lost' | 'adopted' | 'deceased';
export type PostVisibility = 'public' | 'friends' | 'private';
export type LostPetStatus = 'lost' | 'found' | 'closed';
export type AdoptionStatus = 'available' | 'pending' | 'adopted' | 'closed';
export type AdoptionRequestStatus = 'pending' | 'approved' | 'rejected' | 'cancelled';
export type StoreStatus = 'pending' | 'approved' | 'rejected';
export type ServiceStatus = 'active' | 'inactive';
export type ReminderRepeatType = 'none' | 'daily' | 'weekly' | 'monthly' | 'yearly';
export type ReminderStatus = 'pending' | 'completed' | 'missed' | 'cancelled';
export type MessageType = 'text' | 'image' | 'file' | 'audio';
export type ReportTargetType =
  | 'post'
  | 'comment'
  | 'pet_store'
  | 'user'
  | 'lost_pet_report'
  | 'adoption_post';

export interface Role {
  id: number;
  name: string;
  slug: string;
  description?: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface User {
  id: number;
  role_id: number;
  full_name: string;
  email: string;
  phone?: string | null;
  avatar?: string | null;
  date_of_birth?: string | null;
  gender?: Gender | null;
  address?: string | null;
  status?: string;
  email_verified_at?: string | null;
  created_at?: string;
  updated_at?: string;
  role?: Role | null;
  roles?: Role[];
  pets_count?: number;
  posts_count?: number;
  followers_count?: number;
  following_count?: number;
  is_following?: boolean;
}

export interface PetImage {
  id: number;
  pet_id: number;
  image_url: string;
  caption?: string | null;
  sort_order?: number;
  created_at?: string;
}

export interface PetHealthRecord {
  id: number;
  pet_id: number;
  record_type: string;
  title: string;
  description?: string | null;
  clinic_name?: string | null;
  record_date: string;
  next_due_date?: string | null;
  attachment_url?: string | null;
  created_at?: string;
  updated_at?: string;
  pet?: Pet | null;
}

export interface HealthReminder {
  id: number;
  pet_id: number;
  user_id: number;
  title: string;
  reminder_type: string;
  reminder_date: string;
  repeat_type: ReminderRepeatType;
  note?: string | null;
  status: ReminderStatus;
  created_at?: string;
  updated_at?: string;
  pet?: Pick<Pet, 'id' | 'name' | 'species' | 'avatar'> | null;
}

export interface Pet {
  id: number;
  user_id: number;
  name: string;
  species: string;
  breed?: string | null;
  gender: PetGender;
  date_of_birth?: string | null;
  weight?: number | string | null;
  height?: number | string | null;
  color?: string | null;
  description?: string | null;
  avatar?: string | null;
  status: PetStatus;
  created_at?: string;
  updated_at?: string;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'phone'> | null;
  images?: PetImage[];
  health_records?: PetHealthRecord[];
  reminders?: HealthReminder[];
}

export interface PostCategory {
  id: number;
  name: string;
  slug: string;
  description?: string | null;
  status?: string;
  posts_count?: number;
}

export interface PostImage {
  id: number;
  post_id: number;
  image_url: string;
  sort_order?: number;
  created_at?: string;
}

export interface Post {
  id: number;
  user_id: number;
  category_id?: number | null;
  content: string;
  visibility: PostVisibility;
  status?: string;
  created_at?: string;
  updated_at?: string;
  likes_count?: number;
  comments_count?: number;
  is_liked?: boolean;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'role_id'> | null;
  category?: Pick<PostCategory, 'id' | 'name' | 'slug'> | null;
  images?: PostImage[];
}

export interface Comment {
  id: number;
  post_id: number;
  user_id: number;
  parent_id?: number | null;
  content: string;
  status?: string;
  created_at?: string;
  updated_at?: string;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'role_id'> | null;
  replies?: Comment[];
}

export interface LostPetReport {
  id: number;
  user_id: number;
  pet_id?: number | null;
  title: string;
  description: string;
  images?: string[] | null;
  species: string;
  breed?: string | null;
  last_seen_address: string;
  latitude?: number | string | null;
  longitude?: number | string | null;
  lost_date: string;
  contact_phone: string;
  reward?: number | string | null;
  status: LostPetStatus;
  distance_km?: number;
  created_at?: string;
  updated_at?: string;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'phone'> | null;
  pet?: Pick<Pet, 'id' | 'name' | 'species' | 'breed' | 'avatar'> | null;
}

export interface AdoptionPost {
  id: number;
  user_id: number;
  pet_id?: number | null;
  title: string;
  description: string;
  images?: string[] | null;
  species: string;
  breed?: string | null;
  age_description?: string | null;
  gender: PetGender;
  health_status?: string | null;
  adoption_conditions?: string | null;
  contact_phone: string;
  status: AdoptionStatus;
  requests_count?: number;
  created_at?: string;
  updated_at?: string;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'phone'> | null;
  pet?: Pick<Pet, 'id' | 'name' | 'species' | 'breed' | 'avatar'> | null;
}

export interface AdoptionRequest {
  id: number;
  adoption_post_id: number;
  requester_id: number;
  message: string;
  living_conditions?: string | null;
  living_images?: string[] | null;
  experience?: string | null;
  contact_phone: string;
  status: AdoptionRequestStatus;
  admin_note?: string | null;
  created_at?: string;
  updated_at?: string;
  requester?: Pick<User, 'id' | 'full_name' | 'avatar' | 'phone' | 'address'> | null;
  adoption_post?: AdoptionPost | null;
}

export interface PetStoreCategory {
  id: number;
  name: string;
  slug: string;
  description?: string | null;
  status?: string;
  stores_count?: number;
}

export interface PetStoreImage {
  id: number;
  pet_store_id: number;
  image_url: string;
  caption?: string | null;
  sort_order?: number;
  created_at?: string;
}

export interface PetStoreService {
  id: number;
  pet_store_id: number;
  service_name: string;
  description?: string | null;
  price_from?: number | string | null;
  price_to?: number | string | null;
  status: ServiceStatus;
  created_at?: string;
  updated_at?: string;
}

export interface PetStoreReview {
  id: number;
  pet_store_id: number;
  user_id: number;
  rating: number;
  content?: string | null;
  status?: string;
  created_at?: string;
  updated_at?: string;
  user?: Pick<User, 'id' | 'full_name' | 'avatar'> | null;
}

export interface PetStore {
  id: number;
  owner_id: number;
  category_id?: number | null;
  name: string;
  description?: string | null;
  phone: string;
  email?: string | null;
  website?: string | null;
  address: string;
  province_code: string;
  district_code: string;
  ward_code: string;
  latitude?: number | string | null;
  longitude?: number | string | null;
  opening_hours?: string | null;
  status: StoreStatus;
  reviews_count?: number;
  services_count?: number;
  reviews_avg_rating?: number | string | null;
  distance_km?: number;
  created_at?: string;
  updated_at?: string;
  owner?: Pick<User, 'id' | 'full_name' | 'avatar' | 'phone'> | null;
  category?: Pick<PetStoreCategory, 'id' | 'name' | 'slug'> | null;
  images?: PetStoreImage[];
  services?: PetStoreService[];
}

export interface ConversationMember {
  id: number;
  conversation_id: number;
  user_id: number;
  joined_at?: string | null;
  last_read_at?: string | null;
  user?: Pick<User, 'id' | 'full_name' | 'avatar' | 'role_id'> | null;
}

export interface Message {
  id: number;
  conversation_id: number;
  sender_id: number;
  message_type: MessageType;
  content?: string | null;
  attachment_url?: string | null;
  read_at?: string | null;
  created_at?: string;
  updated_at?: string;
  sender?: Pick<User, 'id' | 'full_name' | 'avatar' | 'role_id'> | null;
}

export interface Conversation {
  id: number;
  conversation_type: 'direct' | 'group';
  created_at?: string;
  updated_at?: string;
  members?: ConversationMember[];
  last_message?: Message | null;
  unread_count?: number;
}

export interface AppNotification {
  id: number;
  user_id: number;
  type: string;
  title: string;
  content: string;
  data?: Record<string, unknown> | null;
  read_at?: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface ViolationReport {
  id: number;
  reporter_id: number;
  target_type: ReportTargetType;
  target_id: number;
  reason: string;
  description?: string | null;
  status: 'pending' | 'reviewed' | 'resolved' | 'dismissed' | string;
  handled_by?: number | null;
  handled_at?: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface UploadResult {
  url: string;
  filename: string;
  original_name: string;
  mime_type: string;
  size: number;
}
