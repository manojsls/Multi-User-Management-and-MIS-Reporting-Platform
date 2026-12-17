const Joi = require('@hapi/joi');

exports.loginSchema = Joi.object({
  email: Joi.string().email().required(),
  password: Joi.string().min(6).max(30).required()
});

exports.changePasswordSchema = Joi.object({
  email: Joi.string().email().required(),
  otp: Joi.number().required(),
  newPassword: Joi.string().required(),
  confPassword: Joi.string()
    .valid(Joi.ref('newPassword'))
    .required()
    .messages({
      'any.only': 'Confirm password must match new password',
      'any.required': 'Confirm password is required'
    }),
});

exports.updateProfileSchema = Joi.object({
  name: Joi.string().required(),
  contactPersonName: Joi.string().required(),
  phone: Joi.number().required(),
});

exports.forgetPasswordSchema = Joi.object({
  email: Joi.string().email().required(),
  changePasswordURL: Joi.string().required(),
});