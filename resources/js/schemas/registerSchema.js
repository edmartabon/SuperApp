import { z } from 'zod'

export const registerSchema = z.object({
  firstName: z.string().min(1, 'First name is required'),
  middleName: z.string().optional(),
  surname: z.string().min(1, 'Surname is required'),
  mobile: z.string()
    .min(10, 'Mobile must be 10–15 digits')
    .max(15, 'Mobile must be 10–15 digits')
    .regex(/^\+?\d{10,15}$/, 'Mobile must be 10–15 digits'),
  username: z.string()
    .min(4, 'At least 4 characters')
    .regex(/^[a-zA-Z0-9_]+$/, 'Only letters, numbers, underscores allowed'),
  email: z.string().email('Invalid email'),
  password: z.string()
    .min(8, 'Min 8 chars')
    .regex(/\d/, 'At least one number'),
  passwordConfirmation: z.string().min(1, 'Please confirm password')
}).refine((data) => data.password === data.passwordConfirmation, {
  message: "Passwords do not match",
  path: ["passwordConfirmation"],
})
