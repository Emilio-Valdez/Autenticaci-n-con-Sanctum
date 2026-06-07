import * as yup from 'yup'

export const productoSchema = yup.object({
  nombre: yup.string()
    .required('El nombre es obligatorio')
    .min(3, 'Mínimo 3 caracteres')
    .max(100, 'Máximo 100 caracteres'),
  descripcion: yup.string()
    .max(500, 'Máximo 500 caracteres')
    .nullable(),
  precio: yup.number()
    .transform((value) => (isNaN(value) ? undefined : value))
    .required('El precio es obligatorio')
    .typeError('Debe ser un número')
    .positive('El precio debe ser mayor a cero'),
  stock: yup.number()
    .transform((value) => (isNaN(value) ? undefined : value))
    .required('El stock es obligatorio')
    .typeError('Debe ser un número entero')
    .integer('Debe ser un número entero')
    .min(0, 'El stock no puede ser negativo'),
  categoria_id: yup.string().required('Debes seleccionar una categoría')
})